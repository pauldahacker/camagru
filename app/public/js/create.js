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
  const filePreview = document.getElementById('file-preview');
  const fileInput = document.getElementById('file-input');
  const editSection = document.getElementById('edit-section');
  const editActions = document.getElementById('edit-actions');
  const previewCanvas = document.getElementById('preview-canvas'); 
  const POST_SIZE = 600;
  const backFromEdit = document.getElementById('back-from-edit');
  const overlayButtons = document.querySelectorAll('.overlay-thumb');
  const overlayMetaInput = document.getElementById('overlay_meta');
  const finalUploadForm = document.getElementById('final-upload-form');
  const finalImageInput = document.getElementById('final_image');


  let stream = null;
  let capturedFile = null;
  let capturedObjectUrl = null;
  let selectedOverlay = null;
  let cachedBaseImage = null;
  let baseCrop = null;
  let dragState = null;
  let redrawPending = false;
  let inputFile = null;
  let inputFileUrl = null;
  let sourceFile = null;

  function showFileUpload() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'block';
    stopWebcam();
  }

  function handleFileLoad(event) {
    if (!filePreview) return;
    inputFile = event.target.files?.[0];
    if (!inputFile) return;
    inputFileUrl = URL.createObjectURL(inputFile);
    filePreview.style.display = 'block';
    filePreview.src = inputFileUrl;
    filePreview.onload = null;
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
    sourceFile = capturedFile;
    stopWebcam();
    fillPreviewCanvas(capturedObjectUrl);
    showEditSection();
  }

  function retakeCapture() {
    resetWebcamPreview();
    startWebcam();
  }

  function useFileUpload() {
    if (!inputFile) {
      alert('Choose a file first.');
      return;
    }
    sourceFile = inputFile;
    showEditSection();
    fillPreviewCanvas(inputFileUrl);
  }

  function setFinalImageFromCanvas(callback) {
    if (!sourceFile || !finalImageInput) return;

    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(sourceFile);
    finalImageInput.files = dataTransfer.files;

    if (typeof callback === 'function') {
      callback();
    }
  }

  function showEditSection() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'none';
    webcamSection.style.display = 'none';
    editSection.style.display = 'block';
    editActions.style.display = 'block';
  }

  function fillPreviewCanvas(imageSrc) {
    console.log("Loading image:", imageSrc);

    // Set canvas to fixed 600x600
    previewCanvas.width = POST_SIZE;
    previewCanvas.height = POST_SIZE;
    
    // Set CSS display size
    previewCanvas.style.width = POST_SIZE + 'px';
    previewCanvas.style.height = POST_SIZE + 'px';
    const ctx = previewCanvas.getContext('2d');
    const img = new Image();
    img.onload = function() {
      console.log("Image loaded successfully");
      // center-crop the source image to a square, then draw scaled to POST_SIZE
      const iw = img.naturalWidth || img.width;
      const ih = img.naturalHeight || img.height;
      if (!iw || !ih) {
        // fallback to simple draw
        ctx.drawImage(img, 0, 0, POST_SIZE, POST_SIZE);
        if (selectedOverlay) {
          drawSelectedOverlay();
        }
        return;
      }
      const minDim = Math.min(iw, ih);
      const sx = Math.max(0, Math.floor((iw - minDim) / 2));
      const sy = Math.max(0, Math.floor((ih - minDim) / 2));
      // cache base image and crop so we can redraw quickly during interactions
      cachedBaseImage = img;
      baseCrop = { sx, sy, size: minDim };
      drawBaseAndOverlay();
    };
    img.src = imageSrc;
    img.onerror = function() {
      console.log("Image failed");
    };
  }

  function drawBaseAndOverlay() {
    const ctx = previewCanvas.getContext('2d');
    console.log("Drawing image");

    ctx.clearRect(0, 0, POST_SIZE, POST_SIZE);

    if (cachedBaseImage && baseCrop) {
      ctx.drawImage(cachedBaseImage, baseCrop.sx, baseCrop.sy, baseCrop.size, baseCrop.size, 0, 0, POST_SIZE, POST_SIZE);
      console.log(
            ctx.getImageData(300, 300, 1, 1).data
        );
    }
    if (selectedOverlay) drawSelectedOverlay();
  }

  function drawSelectedOverlay() {
    if (!selectedOverlay?.img) return;
    const ctx = previewCanvas.getContext('2d');
    const targetW = POST_SIZE * selectedOverlay.scale;
    const aspect = (selectedOverlay.img.naturalHeight || 1) / (selectedOverlay.img.naturalWidth || 1);
    const targetH = targetW * aspect;
    selectedOverlay.w = targetW;
    selectedOverlay.h = targetH;
    const dx = Math.round(selectedOverlay.x - targetW / 2);
    const dy = Math.round(selectedOverlay.y - targetH / 2);
    ctx.drawImage(selectedOverlay.img, dx, dy, targetW, targetH);
  }

  function handleOverlaySelection(event) {
    const button = event.currentTarget;
    const overlayPath = button.dataset.overlay;
    if (!overlayPath) return;

    const overlayImg = new Image();
    overlayImg.onload = function () {
      selectedOverlay = {
        name: overlayPath,
        img: overlayImg,
        x: POST_SIZE / 2,
        y: POST_SIZE / 2,
        scale: 1,
      };
      updateOverlayMetaInput();
      drawBaseAndOverlay();
    };
    overlayImg.src = button.querySelector('img')?.src || overlayPath;
  }

  function updateOverlayMetaInput() {
    if (!overlayMetaInput) return;
    const payload = selectedOverlay
      ? { name: selectedOverlay.name, x: selectedOverlay.x, y: selectedOverlay.y, scale: selectedOverlay.scale }
      : {};
    overlayMetaInput.value = JSON.stringify(payload);
  }

  function scheduleRedraw() {
    if (redrawPending) return;
    redrawPending = true;
    requestAnimationFrame(function () {
      redrawPending = false;
      drawBaseAndOverlay();
    });
  }

  function getMousePos(event) {
    const rect = previewCanvas.getBoundingClientRect();
    return {
      x: (event.clientX - rect.left) * (previewCanvas.width / rect.width),
      y: (event.clientY - rect.top) * (previewCanvas.height / rect.height),
    };
  }

  function pointInsideOverlay(point) {
    if (!selectedOverlay) return false;
    const halfW = selectedOverlay.w / 2;
    const halfH = selectedOverlay.h / 2;
    return point.x >= selectedOverlay.x - halfW && point.x <= selectedOverlay.x + halfW &&
      point.y >= selectedOverlay.y - halfH && point.y <= selectedOverlay.y + halfH;
  }

  previewCanvas.addEventListener('mousedown', function (event) {
    if (!selectedOverlay) return;
    const point = getMousePos(event);
    if (!pointInsideOverlay(point)) return;
    dragState = {
      offsetX: selectedOverlay.x - point.x,
      offsetY: selectedOverlay.y - point.y,
    };
  });

  globalThis.addEventListener('mousemove', function (event) {
    if (!dragState || !selectedOverlay) return;
    const point = getMousePos(event);
    selectedOverlay.x = point.x + dragState.offsetX;
    selectedOverlay.y = point.y + dragState.offsetY;
    updateOverlayMetaInput();
    scheduleRedraw();
  });

  globalThis.addEventListener('mouseup', function () {
    dragState = null;
  });

  previewCanvas.addEventListener('wheel', function (event) {
    if (!selectedOverlay) return;
    event.preventDefault();
    const factor = event.deltaY > 0 ? 0.95 : 1.05;
    selectedOverlay.scale = Math.min(3, Math.max(0.1, selectedOverlay.scale * factor));
    updateOverlayMetaInput();
    scheduleRedraw();
  }, { passive: false });

  if (finalUploadForm) {
    finalUploadForm.addEventListener('submit', function (event) {
      event.preventDefault();
      setFinalImageFromCanvas(() => finalUploadForm.submit());
    });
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
  if (overlayButtons) {
    overlayButtons.forEach((button) => {
      button.addEventListener('click', handleOverlaySelection);
    });
  }
  // expose for debugging if needed
  globalThis._createUI = { showFileUpload, showWebcam, backToChoice, startWebcam, stopWebcam };
})();
