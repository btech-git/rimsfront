<?php
/* @var $this ClockController */
/* @var $device AttendanceDevice|null */
$baseUrl = Yii::app()->request->baseUrl;
?>

<?php if ($device === null): ?>
    <div class="alert alert-warning">
        Perangkat ini belum didaftarkan sebagai perangkat absensi.
        HRD perlu login di perangkat ini lalu mendaftarkannya ke cabang.
    </div>
    <div class="d-grid">
        <?php echo CHtml::link('<i class="bi-tablet"></i> Daftarkan perangkat ini (HRD)', array('device/register'), array('class' => 'btn btn-outline-primary')); ?>
    </div>
<?php else: ?>
    <div class="text-center mb-2">
        <div class="badge bg-primary-subtle text-primary-emphasis mb-1">
            <i class="bi-building"></i> <?php echo CHtml::encode($device->getBranchName()); ?> &middot; <?php echo CHtml::encode($device->name); ?>
        </div>
        <div id="clock-now" class="display-6 fw-bold font-monospace"><?php echo date('H:i:s'); ?></div>
        <div class="text-muted small"><?php echo Yii::app()->dateFormatter->format('EEEE, d MMMM yyyy', time()); ?></div>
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

    <div id="attendance-result" class="card text-center mb-3 d-none">
        <div class="card-body">
            <div id="result-type" class="badge fs-6 mb-2"></div>
            <div id="result-name" class="fs-4 fw-bold"></div>
            <div id="result-time" class="text-muted"></div>
        </div>
    </div>
    <div id="attendance-message" class="alert d-none" role="alert"></div>

    <div class="d-grid gap-2 mb-2">
        <button type="button" id="btn-clock" class="btn btn-lg btn-primary" disabled>
            <i class="bi-camera"></i> Ambil Foto Absen
        </button>
    </div>
    <p class="text-muted small text-center">
        Hadapkan wajah ke kamera lalu tekan tombol. Sistem mengenali Anda dari foto dan mencatat absen masuk atau pulang secara otomatis.
    </p>

<script src="<?php echo $baseUrl; ?>/js/vendor/face-api/face-api.js"></script>
<script src="<?php echo $baseUrl; ?>/js/attendance/face-capture.js"></script>
<script>
(function () {
    'use strict';

    var config = {
        modelUrl: <?php echo CJSON::encode($this->module->getModelBaseUrl()); ?>,
        submitUrl: <?php echo CJSON::encode($this->createUrl('submit')); ?>,
        warnAccuracy: <?php echo (int) $this->module->warnLocationAccuracy; ?>,
        resetAfterMs: 6000
    };

    var video = document.getElementById('attendance-video');
    var snapshot = document.getElementById('attendance-snapshot');
    var overlay = document.getElementById('attendance-overlay');
    var button = document.getElementById('btn-clock');
    var messageBox = document.getElementById('attendance-message');
    var resultCard = document.getElementById('attendance-result');
    var state = { camera: false, models: false, location: null, busy: false };
    var resetTimer = null;

    function setStatus(id, ok, text) {
        var icon = ok === null ? 'bi-hourglass-split text-secondary' : (ok ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger');
        document.getElementById(id).innerHTML = '<i class="' + icon + '"></i> ';
        document.getElementById(id).appendChild(document.createTextNode(text));
    }

    function showMessage(type, text) {
        messageBox.className = 'alert alert-' + type;
        messageBox.textContent = text;
    }

    function clearResult() {
        resultCard.classList.add('d-none');
        messageBox.classList.add('d-none');
    }

    function showResult(data) {
        var typeBadge = document.getElementById('result-type');
        typeBadge.textContent = data.repeat ? 'Sudah absen ' + data.type.toLowerCase() : 'Absen ' + data.type;
        typeBadge.className = 'badge fs-6 mb-2 ' + (data.type_code === 'in' ? 'bg-success' : 'bg-danger');
        document.getElementById('result-name').textContent = data.employee;
        document.getElementById('result-time').textContent = 'Pukul ' + data.time;
        resultCard.classList.remove('d-none');
    }

    function hideOverlay() { overlay.classList.add('d-none'); }

    function showOverlay(html) {
        overlay.innerHTML = html;
        overlay.classList.remove('d-none');
    }

    function refreshButton() {
        button.disabled = state.busy || !state.camera || !state.models || !state.location;
    }

    function updateLocation() {
        return AttendanceFace.getLocation(20000).then(function (location) {
            state.location = location;
            var precise = !config.warnAccuracy || location.accuracy <= config.warnAccuracy;
            setStatus('status-location', true, 'Lokasi: ' + location.latitude.toFixed(5) + ', ' + location.longitude.toFixed(5) +
                ' (akurasi ' + Math.round(location.accuracy) + ' m' + (precise ? '' : ', perkiraan') + ')');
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
        clearResult();
        if (resetTimer) { clearTimeout(resetTimer); }

        var canvas = AttendanceFace.captureFrame(video, 640);
        snapshot.src = canvas.toDataURL('image/jpeg', 0.8);
        snapshot.classList.remove('d-none');
        showOverlay('<div class="spinner-border mb-2" role="status"></div><div>Mengenali wajah...</div>');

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
            if (!data.ok) {
                throw new Error(data.message || 'Absensi gagal.');
            }
            showResult(data);
            showMessage(data.repeat ? 'info' : 'success', data.message);
        }).catch(function (error) {
            showMessage('danger', error.message);
        }).then(function () {
            state.busy = false;
            hideOverlay();
            setTimeout(function () { snapshot.classList.add('d-none'); }, 1500);
            resetTimer = setTimeout(clearResult, config.resetAfterMs);
            refreshButton();
        });
    });
})();
</script>
<?php endif; ?>
