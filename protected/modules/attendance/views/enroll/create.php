<?php
/* @var $this EnrollController */
/* @var $employee Employee */
/* @var $profile EmployeeFaceProfile|null */
$baseUrl = Yii::app()->request->baseUrl;
?>
<div class="page-header">
    <h1 class="page-title">Daftar Wajah: <?php echo CHtml::encode($employee->name); ?></h1>
    <div class="page-actions">
        <?php echo CHtml::link('<i class="bi-arrow-left"></i> Daftar', array('index'), array('class' => 'btn btn-outline-secondary btn-sm')); ?>
    </div>
</div>
<?php $this->renderPartial('/_messages'); ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="position-relative bg-dark rounded overflow-hidden mb-2" style="aspect-ratio: 4 / 3; max-width: 640px">
            <video id="enroll-video" class="w-100 h-100" style="object-fit: cover; transform: scaleX(-1)" autoplay muted playsinline></video>
            <div id="enroll-overlay" class="position-absolute top-50 start-50 translate-middle text-white text-center px-3">
                <div class="spinner-border mb-2" role="status"></div>
                <div>Menyiapkan kamera...</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mb-2">
            <button type="button" id="btn-capture" class="btn btn-primary" disabled><i class="bi-camera"></i> Ambil sampel dari kamera</button>
            <label class="btn btn-outline-secondary mb-0">
                <i class="bi-upload"></i> Unggah foto
                <input type="file" id="enroll-file" accept="image/jpeg,image/png" multiple class="d-none" />
            </label>
        </div>
        <p class="text-muted small mb-1" id="enroll-model-status"><i class="bi-hourglass-split"></i> Memuat pengenalan wajah...</p>
        <p class="text-muted small">
            Ambil 2 sampai <?php echo (int) $this->module->maxEnrollmentSamples; ?> sampel dengan wajah menghadap kamera, pencahayaan cukup,
            tanpa masker atau kacamata hitam. Sampel pertama disimpan sebagai foto referensi.
        </p>
    </div>
    <div class="col-lg-6">
        <?php if ($profile !== null): ?>
            <div class="alert alert-info small">
                Karyawan ini sudah terdaftar dengan <?php echo (int) $profile->getSampleCount(); ?> sampel.
                Menyimpan sampel baru akan mengganti data wajah lama.
                <div class="mt-2"><img src="<?php echo $this->createUrl('photo', array('employeeId' => $employee->id)); ?>" class="rounded" style="max-height: 120px" alt="Foto referensi saat ini" /></div>
            </div>
        <?php endif; ?>
        <h2 class="form-section-title">Sampel (<span id="sample-count">0</span>)</h2>
        <div id="sample-list" class="d-flex flex-wrap gap-2 mb-3"></div>
        <div id="enroll-message" class="alert d-none"></div>
        <button type="button" id="btn-save" class="btn btn-primary" disabled><i class="bi-save"></i> Simpan data wajah</button>
        <?php echo CHtml::link('Batal', array('index'), array('class' => 'btn btn-outline-secondary')); ?>
    </div>
</div>

<script src="<?php echo $baseUrl; ?>/js/vendor/face-api/face-api.js"></script>
<script src="<?php echo $baseUrl; ?>/js/attendance/face-capture.js"></script>
<script>
(function () {
    'use strict';

    var config = {
        modelUrl: <?php echo CJSON::encode($this->module->getModelBaseUrl()); ?>,
        saveUrl: <?php echo CJSON::encode($this->createUrl('create', array('employeeId' => $employee->id))); ?>,
        maxSamples: <?php echo (int) $this->module->maxEnrollmentSamples; ?>
    };
    var video = document.getElementById('enroll-video');
    var overlay = document.getElementById('enroll-overlay');
    var captureButton = document.getElementById('btn-capture');
    var saveButton = document.getElementById('btn-save');
    var fileInput = document.getElementById('enroll-file');
    var list = document.getElementById('sample-list');
    var messageBox = document.getElementById('enroll-message');
    var samples = [];
    var state = { camera: false, models: false, busy: false };

    function showMessage(type, text) {
        messageBox.className = 'alert alert-' + type;
        messageBox.textContent = text;
    }

    function refresh() {
        captureButton.disabled = state.busy || !state.camera || !state.models || samples.length >= config.maxSamples;
        fileInput.disabled = state.busy || !state.models || samples.length >= config.maxSamples;
        saveButton.disabled = state.busy || samples.length === 0;
        document.getElementById('sample-count').textContent = samples.length;
    }

    function renderSamples() {
        list.innerHTML = '';
        samples.forEach(function (sample, index) {
            var wrapper = document.createElement('div');
            wrapper.className = 'position-relative';
            var img = document.createElement('img');
            img.src = sample.preview;
            img.className = 'rounded border' + (index === 0 ? ' border-success border-3' : '');
            img.style.width = '96px';
            img.style.height = '72px';
            img.style.objectFit = 'cover';
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 py-0 px-1';
            remove.innerHTML = '&times;';
            remove.addEventListener('click', function () {
                samples.splice(index, 1);
                renderSamples();
            });
            wrapper.appendChild(img);
            wrapper.appendChild(remove);
            list.appendChild(wrapper);
        });
        refresh();
    }

    function addSample(canvas) {
        state.busy = true;
        refresh();
        return AttendanceFace.describe(canvas).then(function (face) {
            samples.push({ canvas: canvas, descriptor: face.descriptor, preview: canvas.toDataURL('image/jpeg', 0.7) });
            messageBox.classList.add('d-none');
            renderSamples();
        }).catch(function (error) {
            showMessage('warning', error.message);
        }).then(function () {
            state.busy = false;
            refresh();
        });
    }

    if (AttendanceFace.isSecureContextOk()) {
        AttendanceFace.startCamera(video).then(function () {
            state.camera = true;
            overlay.classList.add('d-none');
            refresh();
        }, function () {
            overlay.innerHTML = '<div>Kamera tidak tersedia. Gunakan tombol Unggah foto.</div>';
        });
    } else {
        overlay.innerHTML = '<div>Kamera membutuhkan HTTPS. Gunakan tombol Unggah foto.</div>';
    }

    AttendanceFace.loadModels(config.modelUrl).then(function () {
        state.models = true;
        document.getElementById('enroll-model-status').innerHTML = '<i class="bi-check-circle-fill text-success"></i> Pengenalan wajah siap.';
        refresh();
    }, function () {
        document.getElementById('enroll-model-status').innerHTML = '<i class="bi-exclamation-triangle-fill text-danger"></i> Gagal memuat pengenalan wajah.';
    });

    captureButton.addEventListener('click', function () {
        addSample(AttendanceFace.captureFrame(video, 800));
    });

    fileInput.addEventListener('change', function () {
        var files = Array.prototype.slice.call(fileInput.files, 0, config.maxSamples - samples.length);
        fileInput.value = '';
        files.reduce(function (chain, file) {
            return chain.then(function () {
                return AttendanceFace.fileToCanvas(file, 800).then(addSample, function (error) { showMessage('warning', error.message); });
            });
        }, Promise.resolve());
    });

    saveButton.addEventListener('click', function () {
        if (!samples.length) { return; }
        state.busy = true;
        refresh();
        AttendanceFace.canvasToBlob(samples[0].canvas, 0.9).then(function (blob) {
            var form = new FormData();
            form.append('descriptors', JSON.stringify(samples.map(function (s) { return s.descriptor; })));
            form.append('photo', blob, 'reference.jpg');
            return fetch(config.saveUrl, { method: 'POST', body: form, credentials: 'same-origin' });
        }).then(function (response) {
            return response.json().catch(function () {
                throw new Error('Server tidak merespons dengan benar (' + response.status + ').');
            });
        }).then(function (data) {
            if (!data.ok) {
                throw new Error(data.message || 'Gagal menyimpan.');
            }
            window.location.href = data.redirect;
        }).catch(function (error) {
            showMessage('danger', error.message);
            state.busy = false;
            refresh();
        });
    });
})();
</script>
