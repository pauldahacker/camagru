(function () {
  const chooseUpload = document.getElementById('choose-upload');
  const chooseWebcam = document.getElementById('choose-webcam');
  const sourceChoice = document.getElementById('source-choice');
  const fileSection = document.getElementById('file-upload-section');
  const webcamSection = document.getElementById('webcam-section');
  const backFromUpload = document.getElementById('back-from-upload');
  const backFromWebcam = document.getElementById('back-from-webcam');
  const webcamVideo = document.getElementById('webcam-video');
  const captureCanvas = document.getElementById('capture-canvas');
  const captureBtn = document.getElementById('capture-btn');
  const webcamUploadForm = document.getElementById('webcam-upload-form');
  const webcamImageInput = document.getElementById('webcam_image');

  let stream = null;

  function showFileUpload() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'block';
    stopWebcam();
  }

  function showWebcam() {
    sourceChoice.style.display = 'none';
    webcamSection.style.display = 'block';
    startWebcam();
  }

  function backToChoice() {
    sourceChoice.style.display = 'block';
    fileSection.style.display = 'none';
    webcamSection.style.display = 'none';
    stopWebcam();
  }

  async function startWebcam() {
    if (stream) return;
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
      webcamVideo.srcObject = stream;
      await webcamVideo.play();
    } catch (err) {
      console.error('Webcam start error', err);
      alert('Unable to access webcam. Check permissions.');
    }
  }

  function stopWebcam() {
    if (!stream) return;
    stream.getTracks().forEach(t => t.stop());
    stream = null;
    webcamVideo.srcObject = null;
  }

  function captureFrame() {
    if (!webcamVideo.videoWidth) return alert('Camera not ready');
    captureCanvas.width = webcamVideo.videoWidth;
    captureCanvas.height = webcamVideo.videoHeight;
    const ctx = captureCanvas.getContext('2d');
    ctx.drawImage(webcamVideo, 0, 0);
    captureCanvas.toBlob((blob) => {
        if (!blob) {
            alert('Could not capture image.');
            return;
        }

        const file = new File([blob], 'webcam-capture.png', { type: 'image/png' });
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        webcamImageInput.files = dataTransfer.files;

        webcamUploadForm.submit();
    });
  }

  if (chooseUpload) chooseUpload.addEventListener('click', showFileUpload);
  if (chooseWebcam) chooseWebcam.addEventListener('click', showWebcam);
  if (backFromUpload) backFromUpload.addEventListener('click', backToChoice);
  if (backFromWebcam) backFromWebcam.addEventListener('click', backToChoice);
  if (captureBtn) captureBtn.addEventListener('click', captureFrame);

  // expose for debugging if needed
  globalThis._createUI = { showFileUpload, showWebcam, backToChoice, startWebcam, stopWebcam };
})();
