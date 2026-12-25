/*
 * Shared helpers for the attendance pages: camera, GPS and face descriptors (face-api.js).
 * Plain ES5-compatible style so it runs on older phone browsers that support getUserMedia.
 */
(function (window) {
    'use strict';

    var modelsPromise = null;

    function detectorOptions() {
        return new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.4 });
    }

    var AttendanceFace = {
        loadModels: function (modelUrl) {
            if (!modelsPromise) {
                modelsPromise = Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri(modelUrl),
                    faceapi.nets.faceLandmark68Net.loadFromUri(modelUrl),
                    faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl)
                ]);
            }
            return modelsPromise;
        },

        isSecureContextOk: function () {
            return window.isSecureContext !== false && !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
        },

        startCamera: function (video) {
            return navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            }).then(function (stream) {
                video.srcObject = stream;
                video.setAttribute('playsinline', 'true');
                video.muted = true;
                // Some browsers never settle play() for autoplay videos, so wait for frames instead.
                return new Promise(function (resolve) {
                    var done = function () {
                        if (video.videoWidth > 0) {
                            resolve(stream);
                            return true;
                        }
                        return false;
                    };
                    var playing = video.play();
                    if (playing && playing.catch) {
                        playing.catch(function () {});
                    }
                    if (!done()) {
                        video.addEventListener('loadeddata', done);
                        video.addEventListener('playing', done);
                    }
                });
            });
        },

        /** Copies the current video frame to a canvas, scaled down to maxWidth. */
        captureFrame: function (video, maxWidth) {
            var width = video.videoWidth;
            var height = video.videoHeight;
            var scale = Math.min(1, (maxWidth || 640) / width);
            var canvas = document.createElement('canvas');
            canvas.width = Math.round(width * scale);
            canvas.height = Math.round(height * scale);
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas;
        },

        /** Loads an image File into a canvas, scaled down to maxWidth. */
        fileToCanvas: function (file, maxWidth) {
            return new Promise(function (resolve, reject) {
                var url = URL.createObjectURL(file);
                var image = new Image();
                image.onload = function () {
                    var scale = Math.min(1, (maxWidth || 800) / image.naturalWidth);
                    var canvas = document.createElement('canvas');
                    canvas.width = Math.round(image.naturalWidth * scale);
                    canvas.height = Math.round(image.naturalHeight * scale);
                    canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
                    URL.revokeObjectURL(url);
                    resolve(canvas);
                };
                image.onerror = function () {
                    URL.revokeObjectURL(url);
                    reject(new Error('Gambar tidak dapat dibaca.'));
                };
                image.src = url;
            });
        },

        /**
         * Finds exactly one face and returns { descriptor: number[128], score: number }.
         * Rejects with a user facing message when there is no face or more than one.
         */
        describe: function (input) {
            return faceapi.detectAllFaces(input, detectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptors()
                .then(function (results) {
                    if (!results.length) {
                        throw new Error('Wajah tidak terdeteksi. Hadapkan wajah ke kamera dengan pencahayaan yang cukup.');
                    }
                    if (results.length > 1) {
                        throw new Error('Terdeteksi lebih dari satu wajah. Pastikan hanya Anda yang terlihat di kamera.');
                    }
                    var result = results[0];
                    var box = result.detection.box;
                    if (box.width < input.width * 0.15) {
                        throw new Error('Wajah terlalu jauh. Dekatkan wajah ke kamera.');
                    }
                    return {
                        descriptor: Array.prototype.slice.call(result.descriptor),
                        score: result.detection.score
                    };
                });
        },

        canvasToBlob: function (canvas, quality) {
            return new Promise(function (resolve) {
                canvas.toBlob(resolve, 'image/jpeg', quality || 0.85);
            });
        },

        /** Resolves with the best GPS fix ({latitude, longitude, accuracy}) seen within timeoutMs. */
        getLocation: function (timeoutMs) {
            return new Promise(function (resolve, reject) {
                if (!navigator.geolocation) {
                    reject(new Error('Perangkat tidak mendukung GPS.'));
                    return;
                }
                navigator.geolocation.getCurrentPosition(function (position) {
                    resolve({
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                        accuracy: position.coords.accuracy
                    });
                }, function (error) {
                    var message = error.code === 1
                        ? 'Akses lokasi ditolak. Izinkan akses lokasi di pengaturan browser.'
                        : 'Lokasi GPS tidak dapat ditentukan. Aktifkan GPS lalu coba lagi.';
                    reject(new Error(message));
                }, { enableHighAccuracy: true, timeout: timeoutMs || 15000, maximumAge: 30000 });
            });
        },

        /** Local time with UTC offset, e.g. 2026-12-10T19:32:05+07:00 (stored for audit only). */
        deviceDateTime: function () {
            var d = new Date();
            var pad = function (n) { return (n < 10 ? '0' : '') + n; };
            var offset = -d.getTimezoneOffset();
            var sign = offset >= 0 ? '+' : '-';
            offset = Math.abs(offset);
            return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' +
                pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds()) +
                sign + pad(Math.floor(offset / 60)) + ':' + pad(offset % 60);
        }
    };

    window.AttendanceFace = AttendanceFace;
})(window);
