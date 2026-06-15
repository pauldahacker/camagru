<div class="create-and-recent">
  <div class="centered-create">
    <div id="source-choice" class="source-choice">
      <?php if ($error): ?>
        <div class="error-message">
          <p><?php echo htmlspecialchars($error); ?></p>
        </div>
      <?php endif; ?>
      <div class="choice-buttons">
        <button type="button" id="choose-upload" class="big-input-button vast-shadow-regular">Upload</button>
        <button type="button" id="choose-webcam" class="big-input-button vast-shadow-regular">Webcam</button>
      </div>
    </div>

    <div id="file-upload-section" class="centered-section" style="display:none;">
      <img id="file-preview" class="file-preview" alt="Selected file preview" style="display:none;"   >
        <label for="file-input" class="visually-hidden">Choose image to upload</label>
        <input id="file-input" type="file" name="image" accept="image/*" required>
        <div class="form-actions">
          <button type="button" class="nav-button vast-shadow-regular" id="use-btn-file">Use</button>
          <button type="button" class="nav-button vast-shadow-regular" id="back-from-upload">Back</button>
        </div>
    </div>

    <div id="webcam-section" class="centered-section" style="display:none;">
      <h2 class="vast-shadow-regular" style="color: #000000;">Take a picture</h2>
      <video id="webcam-video" playsinline autoplay></video>
      <div id="webcam-preview" class="webcam-preview" style="display:none;">
        <img id="webcam-preview-image" alt="Captured webcam preview">
      </div>
      <canvas id="capture-canvas" style="display:none;"></canvas>
      <div class="form-actions">
        <button type="button" class="nav-button vast-shadow-regular" id="capture-btn">Capture</button>
        <button type="button" class="nav-button vast-shadow-regular" id="use-btn" style="display:none;">Use</button>
        <button type="button" class="nav-button vast-shadow-regular" id="retake-btn" style="display:none;">Retake</button>
        <button type="button" class="nav-button vast-shadow-regular" id="back-from-webcam">Back</button>
      </div>
    </div>

    <div id="edit-section" class="centered-section" style="display:none;">
      <h2 class="vast-shadow-regular" style="color: #000000;">Image Editor</h2>
      <div id="edit-preview-container">
        <canvas id="preview-canvas"></canvas>
        <div id="overlay-options" class="overlay-options">
          <h3 class="vast-shadow-regular" style="color: #000000;">Choose an overlay</h3>
          <div class="overlays-grid">
            <?php foreach ($pngList as $key => $path): ?>
              <button type="button" class="overlay-thumb" data-overlay="<?= htmlspecialchars($key) ?>" aria-label="Select overlay <?= htmlspecialchars($key) ?>">
                <img src="<?= htmlspecialchars($path) ?>" alt="<?= htmlspecialchars($key) ?>">
              </button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="form-actions" id="edit-actions" style="display:none;">
        <button type="submit" form="final-upload-form" class="nav-button vast-shadow-regular">Post</button>
        <button type="button" class="nav-button vast-shadow-regular" id="back-from-edit">Back</button>
      </div>
    </div>
    <form id="final-upload-form" method="POST" action="/create" enctype="multipart/form-data" style="display:none;">
      <input type="file" name="final_image" id="final_image" accept="image/png,image/jpeg,image/gif">
      <input type="hidden" name="overlay_meta" id="overlay_meta" value="">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(CSRF::token()) ?>">
    </form>
  </div>


  <?php if (!empty($posts)): ?>
  <div id="recent-posts" class="recent-posts">
    <h2 class="vast-shadow-regular">Recent Posts</h2>
    <div class="posts-grid">
      <?php foreach ($posts as $post): ?>
        <div class="post">
          <a href="/post/<?= htmlspecialchars($post->id) ?>">
            <img src="<?= htmlspecialchars($post->imagePath) ?>" alt="Post">
          </a>
          <p class="post-info"><?= date('F j, Y g:i A', strtotime($post->createdAt)) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<!-- Inline fallback: basic handlers if external JS fails to load -->
<script>
  (function () {
    try {
      const chooseUpload = document.getElementById('choose-upload');
      const chooseWebcam = document.getElementById('choose-webcam');
      const sourceChoice = document.getElementById('source-choice');
      const fileSection = document.getElementById('file-upload-section');
      const webcamSection = document.getElementById('webcam-section');

      if (chooseUpload) chooseUpload.addEventListener('click', function () {
        if (sourceChoice) sourceChoice.style.display = 'none';
        if (fileSection) fileSection.style.display = 'block';
      });

      if (chooseWebcam) chooseWebcam.addEventListener('click', function () {
        if (sourceChoice) sourceChoice.style.display = 'none';
        if (webcamSection) webcamSection.style.display = 'block';
      });
    } catch (e) {
      console && console.error && console.error('inline fallback init error', e);
    }
  })();
</script>

<script src="/js/create.js"></script>
