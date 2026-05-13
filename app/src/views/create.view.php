<div class="centered-create">
  <div id="source-choice" class="source-choice">
    <h2>Choose input source</h2>
    <div class="choice-buttons">
      <button type="button" id="choose-upload" class="big-input-button vast-shadow-regular">Upload File</button>
      <button type="button" id="choose-webcam" class="big-input-button vast-shadow-regular">Use Webcam</button>
    </div>
  </div>

  <div id="file-upload-section" class="centered-section" style="display:none;">
    <h3>Upload an image</h3>
    <form method="POST" action="/create" enctype="multipart/form-data">
      <input type="file" name="image" accept="image/*" required>
      <div class="form-actions">
        <button type="submit" class="nav-button">Upload</button>
        <button type="button" class="nav-button" id="back-from-upload">Back</button>
      </div>
    </form>
  </div>

  <div id="webcam-section" class="centered-section" style="display:none;">
    <h3>Capture from webcam</h3>
    <video id="webcam-video" playsinline autoplay></video>
    <canvas id="capture-canvas" style="display:none;"></canvas>
    <div class="form-actions">
      <button type="button" class="nav-button" id="capture-btn">Capture</button>
      <button type="button" class="nav-button" id="back-from-webcam">Back</button>
    </div>
    <form id="webcam-upload-form" method="POST" action="/create" style="display:none;" enctype="multipart/form-data">
      <input type="file" name="webcam_image" id="webcam_image" accept="image/png,image/jpeg,image/gif">
    </form>
  </div>
</div>

<script src="/js/create.js"></script>
