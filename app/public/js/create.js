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
  const fileStage = document.getElementById('file-stage');
  const stages = document.querySelectorAll('.stage');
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
  const MAX_UPLOAD_BYTES = 10 * 1024 * 1024;
  const backFromEdit = document.getElementById('back-from-edit');
  const overlayButtons = document.querySelectorAll('.overlay-thumb');
  const overlayMetaInput = document.getElementById('overlay_meta');
  const finalUploadForm = document.getElementById('final-upload-form');
  const finalImageInput = document.getElementById('final_image');
  const postBtn = document.getElementById('post-btn');
  const overlayHint = document.getElementById('overlay-hint');
  const overlayOptions = document.getElementById('overlay-options');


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

  // The overlay picker only appears once there is a picture to put it on:
  // the live webcam, or a file the user has chosen.
  function setOverlayPickerVisible(visible) {
    if (overlayOptions) overlayOptions.style.display = visible ? 'flex' : 'none';
  }

  function showFileUpload() {
    sourceChoice.style.display = 'none';
    fileSection.style.display = 'block';
    setOverlayPickerVisible(!!inputFile);
    stopWebcam();
  }

  function handleFileLoad(event) {
    if (!filePreview) return;
    inputFile = event.target.files?.[0];
    if (!inputFile) return;
    if (inputFile.size > MAX_UPLOAD_BYTES) {
      alert('This image is too large. The maximum size is 10 MB.');
      event.target.value = '';
      inputFile = null;
      fileStage.style.display = 'none';
      setOverlayPickerVisible(false);
      updateActionButtons();
      return;
    }
    if (inputFileUrl) URL.revokeObjectURL(inputFileUrl);
    inputFileUrl = URL.createObjectURL(inputFile);
    filePreview.src = inputFileUrl;
    fileStage.style.display = 'block';
    setOverlayPickerVisible(true);
    updateActionButtons();
  }

  function showWebcam() {
    sourceChoice.style.display = 'none';
    webcamSection.style.display = 'block';
    setOverlayPickerVisible(true);
    startWebcam();
  }

  function backToChoice() {
    sourceChoice.style.display = 'block';
    fileSection.style.display = 'none';
    webcamSection.style.display = 'none';
    editSection.style.display = 'none';
    editActions.style.display = 'none';
    setOverlayPickerVisible(false);
    stopWebcam();
    resetWebcamPreview();
  }

  function showCaptureState() {
    webcamVideo.style.display = 'none';
    webcamPreviewImage.style.display = 'block';
    captureBtn.style.display = 'none';
    useBtn.style.display = 'inline-flex';
    retakeBtn.style.display = 'inline-flex';
  }

  function showLiveState() {
    webcamVideo.style.display = 'block';
    webcamPreviewImage.style.display = 'none';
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
    if (!selectedOverlay) return alert('Choose an overlay first.');
    if (!webcamVideo.videoWidth) return alert('Camera not ready');
        
    // Set canvas to fixed 600x600
    captureCanvas.width = POST_SIZE;
    captureCanvas.height = POST_SIZE;
    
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
    if (!selectedOverlay) return alert('Choose an overlay first.');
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
    if (!selectedOverlay) return alert('Choose an overlay first.');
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
    // Set canvas to fixed 600x600
    previewCanvas.width = POST_SIZE;
    previewCanvas.height = POST_SIZE;
    // Display size comes from CSS so the canvas can shrink on small screens
    const ctx = previewCanvas.getContext('2d');
    const img = new Image();
    img.onload = function() {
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
      alert('Could not load this image. Please choose another one.');
    };
  }

  function drawBaseAndOverlay() {
    const ctx = previewCanvas.getContext('2d');
    ctx.clearRect(0, 0, POST_SIZE, POST_SIZE);

    if (cachedBaseImage && baseCrop) {
      ctx.drawImage(cachedBaseImage, baseCrop.sx, baseCrop.sy, baseCrop.size, baseCrop.size, 0, 0, POST_SIZE, POST_SIZE);
    }
    if (selectedOverlay) drawSelectedOverlay();
    positionStageOverlays();
  }

  // Live preview (webcam / chosen file): the overlay is an <img> laid over the
  // square preview, placed with the same x/y/scale the server will use.
  function positionStageOverlays() {
    stages.forEach((stage) => {
      const layer = stage.querySelector('.stage-overlay');
      if (!layer) return;
      if (!selectedOverlay) {
        layer.style.display = 'none';
        return;
      }
      const w = selectedOverlay.scale * 100;
      const aspect = (selectedOverlay.img.naturalHeight || 1) / (selectedOverlay.img.naturalWidth || 1);
      if (layer.src !== selectedOverlay.img.src) layer.src = selectedOverlay.img.src;
      layer.style.display = 'block';
      layer.style.width = w + '%';
      layer.style.left = (selectedOverlay.x / POST_SIZE * 100 - w / 2) + '%';
      layer.style.top = (selectedOverlay.y / POST_SIZE * 100 - (w * aspect) / 2) + '%';
    });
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
      // keep the position/size the user already chose when switching overlays
      selectedOverlay = {
        name: overlayPath,
        img: overlayImg,
        x: selectedOverlay ? selectedOverlay.x : POST_SIZE / 2,
        y: selectedOverlay ? selectedOverlay.y : POST_SIZE / 2,
        scale: selectedOverlay ? selectedOverlay.scale : 1,
      };
      const aspect = (overlayImg.naturalHeight || 1) / (overlayImg.naturalWidth || 1);
      selectedOverlay.w = POST_SIZE * selectedOverlay.scale;
      selectedOverlay.h = selectedOverlay.w * aspect;
      updateOverlayMetaInput();
      markSelectedOverlay(button);
      updateActionButtons();
      drawBaseAndOverlay();
    };
    overlayImg.src = button.querySelector('img')?.src || overlayPath;
  }

  // The capture/use/post buttons stay disabled until an overlay is picked.
  function updateActionButtons() {
    const ready = !!selectedOverlay;
    if (captureBtn) captureBtn.disabled = !ready;
    if (useBtnFile) useBtnFile.disabled = !ready || !inputFile;
    if (postBtn) postBtn.disabled = !ready;
    if (overlayHint) {
      overlayHint.textContent = ready
        ? 'Drag the overlay to move it, scroll on it to resize it.'
        : 'Pick an overlay to continue.';
    }
  }

  function markSelectedOverlay(selectedButton) {
    overlayButtons.forEach((button) => {
      const isSelected = button === selectedButton;
      button.classList.toggle('selected', isSelected);
      button.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });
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

  // Converts a pointer position to the 600x600 coordinates of the element being dragged on.
  let dragSurface = previewCanvas;
  function getMousePos(event) {
    const rect = dragSurface.getBoundingClientRect();
    return {
      x: (event.clientX - rect.left) * (POST_SIZE / rect.width),
      y: (event.clientY - rect.top) * (POST_SIZE / rect.height),
    };
  }

  function pointInsideOverlay(point) {
    if (!selectedOverlay) return false;
    const halfW = selectedOverlay.w / 2;
    const halfH = selectedOverlay.h / 2;
    return point.x >= selectedOverlay.x - halfW && point.x <= selectedOverlay.x + halfW &&
      point.y >= selectedOverlay.y - halfH && point.y <= selectedOverlay.y + halfH;
  }

  // Dragging works with a mouse and with a finger (touch events).
  function startDrag(event, surface) {
    if (!selectedOverlay) return false;
    dragSurface = surface;
    const point = getMousePos(event);
    if (!pointInsideOverlay(point)) return false;
    dragState = {
      offsetX: selectedOverlay.x - point.x,
      offsetY: selectedOverlay.y - point.y,
    };
    return true;
  }

  function moveDrag(event) {
    if (!dragState || !selectedOverlay) return false;
    const point = getMousePos(event);
    selectedOverlay.x = point.x + dragState.offsetX;
    selectedOverlay.y = point.y + dragState.offsetY;
    updateOverlayMetaInput();
    scheduleRedraw();
    return true;
  }

  function endDrag() {
    dragState = null;
  }

  window.addEventListener('mousemove', moveDrag);
  window.addEventListener('mouseup', endDrag);

  // The overlay can be moved (drag) and resized (wheel) on the editor canvas
  // and directly on the live webcam / file preview.
  [previewCanvas, ...stages].forEach((surface) => {
    surface.addEventListener('mousedown', function (event) {
      if (startDrag(event, surface)) event.preventDefault();
    });
    surface.addEventListener('touchstart', function (event) {
      if (event.touches.length === 1 && startDrag(event.touches[0], surface)) event.preventDefault();
    }, { passive: false });
    surface.addEventListener('touchmove', function (event) {
      if (event.touches.length === 1 && moveDrag(event.touches[0])) event.preventDefault();
    }, { passive: false });
    surface.addEventListener('touchend', endDrag);
    surface.addEventListener('touchcancel', endDrag);
    surface.addEventListener('wheel', function (event) {
      if (!selectedOverlay) return;
      event.preventDefault();
      const factor = event.deltaY > 0 ? 0.95 : 1.05;
      selectedOverlay.scale = Math.min(3, Math.max(0.1, selectedOverlay.scale * factor));
      updateOverlayMetaInput();
      scheduleRedraw();
    }, { passive: false });
  });

  if (finalUploadForm) {
    finalUploadForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!selectedOverlay) return;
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
  updateActionButtons();
  // expose for debugging if needed
  window._createUI = { showFileUpload, showWebcam, backToChoice, startWebcam, stopWebcam };
})();
