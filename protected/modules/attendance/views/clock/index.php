<?php
/* @var $this ClockController */
/* @var $employee Employee|null */
/* @var $profile EmployeeFaceProfile|null */
/* @var $nextType string */
/* @var $recentLogs EmployeeAttendanceLog[] */
$baseUrl = Yii::app()->request->baseUrl;
?>

<?php if ($employee === null): ?>
    <div class="alert alert-warning">
        Akun <strong><?php echo CHtml::encode(Yii::app()->user->name); ?></strong> belum terhubung dengan data karyawan.
        Hubungi HRD untuk menghubungkan akun Anda.
    </div>
<?php elseif ($profile === null): ?>
    <div class="alert alert-warning">
        Halo <strong><?php echo CHtml::encode($employee->name); ?></strong>, wajah Anda belum didaftarkan.
        Minta HRD untuk mendaftarkan foto wajah Anda sebelum melakukan absensi.
    </div>
<?php else: ?>
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <div>
            <div class="fs-5 fw-bold"><?php echo CHtml::encode($employee->name); ?></div>
            <div class="text-muted small">
                Jadwal: <?php echo CHtml::encode(substr($employee->clock_in_time, 0, 5)); ?> - <?php echo CHtml::encode(substr($employee->clock_out_time, 0, 5)); ?>
            </div>
        </div>
        <div class="text-end">
            <div id="clock-now" class="fs-4 fw-bold font-monospace"><?php echo date('H:i:s'); ?></div>
            <div class="text-muted small"><?php echo Yii::app()->dateFormatter->format('EEEE, d MMMM yyyy', time()); ?></div>
        </div>
    </div>

    <div class="position-relative bg-dark rounded overflow-hidden mb-2" style="aspect-ratio: 4 / 3">
        <video id="attendance-video" class="w-100 h-100" style="object-fit: cover; transform: scaleX(-1)" autoplay muted playsinline></video>
        <img id="attendance-snapshot" class="w-100 h-100 position-absolute top-0 start-0 d-none" style="object-fit: cover; transform: scaleX(-1)" alt="Foto absensi" />
        <div id="attendance-overlay" class="position-absolute top-50 start-50 translate-middle text-white text-center px-3">
            <div class="spinner-border mb-2" role="status"></div>
            <div>Menyiapkan kamera...</div>
        </div>
    </div>

    <ul class="list-unstyled small mb-3">
        <li id="status-model"><i class="bi-hourglass-split text-secondary"></i> Memuat pengenalan wajah...</li>
        <li id="status-location"><i class="bi-hourglass-split text-secondary"></i> Mencari lokasi GPS...</li>
    </ul>

    <div id="attendance-message" class="alert d-none" role="alert"></div>

    <div class="d-grid gap-2 mb-4">
        <button type="button" id="btn-clock" class="btn btn-lg <?php echo $nextType === EmployeeAttendanceLog::TYPE_IN ? 'btn-success' : 'btn-danger'; ?>" data-type="<?php echo CHtml::encode($nextType); ?>" disabled>
            <i class="bi-camera"></i>
            <span id="btn-clock-label"><?php echo $nextType === EmployeeAttendanceLog::TYPE_IN ? 'Absen Masuk' : 'Absen Pulang'; ?></span>
        </button>
    </div>
<?php endif; ?>

<?php if ($employee !== null): ?>
    <h6 class="border-bottom pb-1">Riwayat 7 hari terakhir</h6>
    <?php if (empty($recentLogs)): ?>
        <p class="text-muted small">Belum ada absensi.</p>
    <?php else: ?>
        <table class="table table-sm small align-middle" id="recent-logs">
            <tbody>
                <?php foreach ($recentLogs as $log): ?>
                    <tr>
                        <td><?php echo Yii::app()->dateFormatter->format('EEE d/MM HH:mm', strtotime($log->log_datetime)); ?></td>
                        <td>
                            <span class="badge <?php echo $log->log_type === EmployeeAttendanceLog::TYPE_IN ? 'bg-success' : 'bg-danger'; ?>"><?php echo CHtml::encode($log->getTypeLabel()); ?></span>
                        </td>
                        <td>
                            <?php if ($log->verification_status === EmployeeAttendanceLog::STATUS_VERIFIED): ?>
                                <i class="bi-check-circle-fill text-success"></i>
                            <?php else: ?>
                                <i class="bi-x-circle-fill text-danger"></i>
                            <?php endif; ?>
                            <?php echo CHtml::encode($log->getStatusLabel()); ?>
                        </td>
                        <td class="text-end"><?php echo CHtml::link('<i class="bi-geo-alt"></i>', $log->getMapUrl(), array('target' => '_blank', 'rel' => 'noopener', 'title' => 'Lihat lokasi')); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<?php if ($employee !== null && $profile !== null): ?>
<script src="<?php echo $baseUrl; ?>/js/vendor/face-api/face-api.js"></script>
<script src="<?php echo $baseUrl; ?>/js/attendance/face-capture.js"></script>
<script>
(function () {
    'use strict';

    var config = {
        modelUrl: <?php echo CJSON::encode($this->module->getModelBaseUrl()); ?>,
        submitUrl: <?php echo CJSON::encode($this->createUrl('submit')); ?>,
        maxAccuracy: <?php echo (int) $this->module->maxLocationAccuracy; ?>,
        labels: { 'in': 'Absen Masuk', 'out': 'Absen Pulang' }
    };

    var video = document.getElementById('attendance-video');
    var snapshot = document.getElementById('attendance-snapshot');
    var overlay = document.getElementById('attendance-overlay');
    var button = document.getElementById('btn-clock');
    var buttonLabel = document.getElementById('btn-clock-label');
    var messageBox = document.getElementById('attendance-message');
    var state = { camera: false, models: false, location: null, busy: false };

    function setStatus(id, ok, text) {
        var icon = ok === null ? 'bi-hourglass-split text-secondary' : (ok ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger');
        document.getElementById(id).innerHTML = '<i class="' + icon + '"></i> ' + text;
    }

    function showMessage(type, text) {
        messageBox.className = 'alert alert-' + type;
        messageBox.textContent = text;
    }

    function hideOverlay() { overlay.classList.add('d-none'); }

    function showOverlay(html) {
        overlay.innerHTML = html;
        overlay.classList.remove('d-none');
    }

    function refreshButton() {
        button.disabled = state.busy || !state.camera || !state.models || !state.location;
    }

    function setNextType(type) {
        button.setAttribute('data-type', type);
        buttonLabel.textContent = config.labels[type];
        button.classList.toggle('btn-success', type === 'in');
        button.classList.toggle('btn-danger', type === 'out');
    }

    function updateLocation() {
        return AttendanceFace.getLocation(20000).then(function (location) {
            state.location = location;
            var good = !config.maxAccuracy || location.accuracy <= config.maxAccuracy;
            setStatus('status-location', good, 'Lokasi: ' + location.latitude.toFixed(5) + ', ' + location.longitude.toFixed(5) +
                ' (akurasi ' + Math.round(location.accuracy) + ' m)' + (good ? '' : ' - kurang akurat'));
            refreshButton();
            return location;
        }, function (error) {
            setStatus('status-location', false, error.message);
            throw error;
        });
    }

    setInterval(function () {
        var now = new Date();
        var pad = function (n) { return (n < 10 ? '0' : '') + n; };
        document.getElementById('clock-now').textContent = pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
    }, 1000);

    if (!AttendanceFace.isSecureContextOk()) {
        showOverlay('<i class="bi-camera-video-off fs-1"></i><div>Kamera tidak tersedia. Halaman ini harus dibuka melalui HTTPS.</div>');
        setStatus('status-model', false, 'Kamera tidak dapat diakses.');
        return;
    }

    AttendanceFace.startCamera(video).then(function () {
        state.camera = true;
        hideOverlay();
        refreshButton();
    }, function () {
        showOverlay('<i class="bi-camera-video-off fs-1"></i><div>Izin kamera ditolak. Izinkan akses kamera lalu muat ulang halaman.</div>');
    });

    AttendanceFace.loadModels(config.modelUrl).then(function () {
        state.models = true;
        setStatus('status-model', true, 'Pengenalan wajah siap.');
        refreshButton();
    }, function () {
        setStatus('status-model', false, 'Gagal memuat pengenalan wajah. Periksa koneksi lalu muat ulang.');
    });

    updateLocation().catch(function () {});

    button.addEventListener('click', function () {
        if (state.busy) { return; }
        state.busy = true;
        refreshButton();
        messageBox.classList.add('d-none');

        var type = button.getAttribute('data-type');
        var canvas = AttendanceFace.captureFrame(video, 640);
        snapshot.src = canvas.toDataURL('image/jpeg', 0.8);
        snapshot.classList.remove('d-none');
        showOverlay('<div class="spinner-border mb-2" role="status"></div><div>Memverifikasi wajah...</div>');

        var face;
        AttendanceFace.describe(canvas).then(function (result) {
            face = result;
            // Refresh the GPS fix so the stored location is current.
            return updateLocation().catch(function () { return state.location; });
        }).then(function () {
            if (!state.location) {
                throw new Error('Lokasi GPS belum tersedia.');
            }
            return AttendanceFace.canvasToBlob(canvas, 0.85);
        }).then(function (blob) {
            var form = new FormData();
            form.append('log_type', type);
            form.append('latitude', state.location.latitude);
            form.append('longitude', state.location.longitude);
            form.append('accuracy', state.location.accuracy);
            form.append('device_datetime', AttendanceFace.deviceDateTime());
            form.append('descriptor', JSON.stringify(face.descriptor));
            form.append('photo', blob, 'attendance.jpg');
            return fetch(config.submitUrl, { method: 'POST', body: form, credentials: 'same-origin' });
        }).then(function (response) {
            return response.json().catch(function () {
                throw new Error('Server tidak merespons dengan benar (' + response.status + ').');
            });
        }).then(function (data) {
            if (data.next_type) {
                setNextType(data.next_type);
            }
            if (!data.ok) {
                throw new Error(data.message || 'Absensi gagal.');
            }
            showMessage('success', data.message);
            setTimeout(function () { window.location.reload(); }, 2500);
        }).catch(function (error) {
            showMessage('danger', error.message);
        }).then(function () {
            state.busy = false;
            hideOverlay();
            setTimeout(function () { snapshot.classList.add('d-none'); }, 1500);
            refreshButton();
        });
    });
})();
</script>
<?php endif; ?>
