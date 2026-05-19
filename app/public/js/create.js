(function () {
  const chooseUpload = document.getElementById('choose-upload');
  const chooseWebcam = document.getElementById('choose-webcam');
  const sourceChoice = document.getElementById('source-choice');
  const fileSection = document.getElementById('file-upload-section');
  const useBtnFile = document.getElementById('use-btn-file');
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
  const filePreview = document.getElementById('file-preview');
  const fileInput = document.getElementById('file-input');
  const editSection = document.getElementById('edit-section');
  const editActions = document.getElementById('edit-actions');
  const previewCanvas = document.getElementById('preview-canvas'); 
  const POST_SIZE = 600;
  const backFromEdit = document.getElementById('back-from-edit');

  let stream = null;
  let capturedFile = null;
  let capturedObjectUrl = null;

  function showFileUpload() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'block';
    stopWebcam();
  }

  function handleFileLoad(event) {
    if (!filePreview) return;
    const file = event.target.files && event.target.files[0];
    if (!file) return;
    filePreview.style.display = 'block';
    filePreview.src = URL.createObjectURL(file);
    filePreview.onload = function () {
      URL.revokeObjectURL(filePreview.src);
    };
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
    editSection.style.display = 'none';
    editActions.style.display = 'none';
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
        
    // Set canvas to fixed 600x600
    captureCanvas.width = POST_SIZE;
    captureCanvas.height = POST_SIZE;
    
    // Set CSS display size
    captureCanvas.style.width = POST_SIZE + 'px';
    captureCanvas.style.height = POST_SIZE + 'px';
    
    // Draw video onto canvas with center-crop scaling
    const ctx = captureCanvas.getContext('2d');
    const videoW = webcamVideo.videoWidth;
    const videoH = webcamVideo.videoHeight;
    const minDim = Math.min(videoW, videoH);
    const cropX = (videoW - minDim) / 2;
    const cropY = (videoH - minDim) / 2;
    
    ctx.drawImage(
      webcamVideo,
      cropX, cropY, minDim, minDim, // source crop
      0, 0, POST_SIZE, POST_SIZE // destination
    );
    
    captureCanvas.toBlob((blob) => {
        if (!blob) {
            alert('Could not capture image.');
            return;
        }

        if (capturedObjectUrl) {
          URL.revokeObjectURL(capturedObjectUrl);
        }

        capturedFile = new File([blob], 'webcam-capture.jpg', { type: 'image/jpeg' });
        capturedObjectUrl = URL.createObjectURL(blob);
        webcamPreviewImage.src = capturedObjectUrl;

        showCaptureState();
    }, 'image/jpeg', 0.9);
  }

  function useCapturedImage() {
    if (!capturedFile) {
      alert('Take a capture first.');
      return;
    }

    //const dataTransfer = new DataTransfer();
    //dataTransfer.items.add(capturedFile);
    //webcamImageInput.files = dataTransfer.files;

    stopWebcam();
    //webcamUploadForm.submit();
    fillPreviewCanvas(capturedObjectUrl);
    showEditSection();
  }

  function retakeCapture() {
    resetWebcamPreview();
    startWebcam();
  }

  function useFileUpload() {
    if (!fileInput.files || !fileInput.files[0]) {
      alert('Choose a file first.');
      return;
    }
    const file = fileInput.files[0];
    showEditSection();
    fillPreviewCanvas(URL.createObjectURL(file));
  }

  function showEditSection() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'none';
    webcamSection.style.display = 'none';
    editSection.style.display = 'block';
    editActions.style.display = 'block';
  }

  function fillPreviewCanvas(imageSrc) {
    // Set canvas to fixed 600x600
    previewCanvas.width = POST_SIZE;
    previewCanvas.height = POST_SIZE;
    
    // Set CSS display size
    previewCanvas.style.width = POST_SIZE + 'px';
    previewCanvas.style.height = POST_SIZE + 'px';
    const ctx = previewCanvas.getContext('2d');
    const img = new Image();
    img.onload = function() {
      // center-crop the source image to a square, then draw scaled to POST_SIZE
      const iw = img.naturalWidth || img.width;
      const ih = img.naturalHeight || img.height;
      if (!iw || !ih) {
        // fallback to simple draw
        ctx.drawImage(img, 0, 0, POST_SIZE, POST_SIZE);
        return;
      }
      const minDim = Math.min(iw, ih);
      const sx = Math.max(0, Math.floor((iw - minDim) / 2));
      const sy = Math.max(0, Math.floor((ih - minDim) / 2));
      ctx.clearRect(0, 0, POST_SIZE, POST_SIZE);
      ctx.drawImage(img, sx, sy, minDim, minDim, 0, 0, POST_SIZE, POST_SIZE);
    };
    img.src = imageSrc;
  }

  if (chooseUpload) chooseUpload.addEventListener('click', showFileUpload);
  if (chooseWebcam) chooseWebcam.addEventListener('click', showWebcam);
  if (backFromUpload) backFromUpload.addEventListener('click', backToChoice);
  if (backFromWebcam) backFromWebcam.addEventListener('click', backToChoice);
  if (backFromEdit) backFromEdit.addEventListener('click', backToChoice);
  if (captureBtn) captureBtn.addEventListener('click', captureFrame);
  if (useBtn) useBtn.addEventListener('click', useCapturedImage);
  if (retakeBtn) retakeBtn.addEventListener('click', retakeCapture);
  if (useBtnFile) useBtnFile.addEventListener('click', useFileUpload);
  if (fileInput) fileInput.addEventListener('change', handleFileLoad);

  // expose for debugging if needed
  globalThis._createUI = { showFileUpload, showWebcam, backToChoice, startWebcam, stopWebcam };
})();
