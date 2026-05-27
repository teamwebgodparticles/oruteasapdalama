<main id="main" class="main">
    <div class="pagetitle mb-4">
        <h1>QR Code Scanner</h1>
    </div>
    <section class="section text-center">
        <button class="btn btn-primary mb-3" id="startScannerBtn">
            <i class="bi bi-qr-code-scan me-2"></i> Start Scanner
        </button>
        <video id="cameraPreview" autoplay playsinline style="width:300px; display:none; border:2px solid #333; border-radius:8px;"></video>
        <div id="cameraMessage" class="alert alert-danger mt-3" style="display:none;"></div>
    </section>
</main>

<script>
    let stream = null;
    document.getElementById('startScannerBtn').addEventListener('click', async function() {
        const video = document.getElementById('cameraPreview');
        const msg = document.getElementById('cameraMessage');
        msg.style.display = "none";
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "environment"
                }
            });
            video.srcObject = stream;
            video.style.display = "block";

        } catch (err) {
            video.style.display = "none";
            msg.style.display = "block";
            if (err.name === 'NotAllowedError') {
                msg.textContent = "Camera access denied. Please allow camera permission.";
            } else if (err.name === 'NotFoundError') {
                msg.textContent = "No camera found on this device.";
            } else {
                msg.textContent = "Camera error: " + err.message;
            }
        }
    });
</script>