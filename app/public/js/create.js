(function () {
  const chooseUpload = document.getElementById('choose-upload');
  const chooseWebcam = document.getElementById('choose-webcam');
  const sourceChoice = document.getElementById('source-choice');
  const fileSection = document.getElementById('file-upload-section');
  const webcamSection = document.getElementById('webcam-section');
  const backFromUpload = document.getElementById('back-from-upload');
  const backFromWebcam = document.getElementById('back-from-webcam');
  const webcamVideo = document.getElementById('webcam-video');
  const webcamPreview = document.getElementById('webcam-preview');
  const webcamPreviewImage = document.getElementById('webcam-preview-image');
  const captureCanvas = document.getElementById('capture-canvas');
  const captureBtn = document.getElementById('capture-btn');
  const useBtn = document.getElementById('use-btn');
  const retakeBtn = document.getElementById('retake-btn');
  const webcamUploadForm = document.getElementById('webcam-upload-form');
  const webcamImageInput = document.getElementById('webcam_image');

  let stream = null;
  let capturedFile = null;
  let capturedObjectUrl = null;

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
    resetWebcamPreview();
  }

  function showCaptureState() {
    webcamVideo.style.display = 'none';
    webcamPreview.style.display = 'block';
    captureBtn.style.display = 'none';
    useBtn.style.display = 'inline-flex';
    retakeBtn.style.display = 'inline-flex';
  }

  function showLiveState() {
    webcamVideo.style.display = 'block';
    webcamPreview.style.display = 'none';
    captureBtn.style.display = 'inline-flex';
    useBtn.style.display = 'none';
    retakeBtn.style.display = 'none';
  }

  function resetWebcamPreview() {
    capturedFile = null;
    if (capturedObjectUrl) {
      URL.revokeObjectURL(capturedObjectUrl);
      capturedObjectUrl = null;
    }
    webcamPreviewImage.removeAttribute('src');
    showLiveState();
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

        if (capturedObjectUrl) {
          URL.revokeObjectURL(capturedObjectUrl);
        }

        capturedFile = new File([blob], 'webcam-capture.png', { type: 'image/png' });
        capturedObjectUrl = URL.createObjectURL(blob);
        webcamPreviewImage.src = capturedObjectUrl;

        showCaptureState();
    });
  }

  function useCapturedImage() {
    if (!capturedFile) {
      alert('Take a capture first.');
      return;
    }

    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(capturedFile);
    webcamImageInput.files = dataTransfer.files;

    stopWebcam();
    webcamUploadForm.submit();
  }

  function retakeCapture() {
    resetWebcamPreview();
    startWebcam();
  }

  if (chooseUpload) chooseUpload.addEventListener('click', showFileUpload);
  if (chooseWebcam) chooseWebcam.addEventListener('click', showWebcam);
  if (backFromUpload) backFromUpload.addEventListener('click', backToChoice);
  if (backFromWebcam) backFromWebcam.addEventListener('click', backToChoice);
  if (captureBtn) captureBtn.addEventListener('click', captureFrame);
  if (useBtn) useBtn.addEventListener('click', useCapturedImage);
  if (retakeBtn) retakeBtn.addEventListener('click', retakeCapture);

  // expose for debugging if needed
  globalThis._createUI = { showFileUpload, showWebcam, backToChoice, startWebcam, stopWebcam };
})();
