<?php
$API_URL = "https://erin-unabandoning-emulously.ngrok-free.dev/predict"; 

$result = null;
$error = null;
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submitted = true;
    $url = trim($_POST["url"]);
    $payload = json_encode(["url" => $url]);

    $ch = curl_init($API_URL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $apiResponse = curl_exec($ch);

    if ($apiResponse === false) {
        $error = curl_error($ch);
    } else {
        $result = json_decode($apiResponse, true);
    }

    curl_close($ch);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NeonShield - URL Phishing Detector</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

<style>
    :root{
        --bg1: #070617;
        --bg2: #0f1124;
        --neon1: #00eaff;
        --neon2: #985cff;
    }

    body{
        font-family: 'Inter', sans-serif;
        background: radial-gradient(circle at 10% 20%, rgba(0,234,255,0.08), transparent),
                    radial-gradient(circle at 90% 80%, rgba(152,92,255,0.08), transparent),
                    linear-gradient(180deg, var(--bg1), var(--bg2));
        color: white;
        min-height: 100vh;
        padding: 40px 20px;
    }

    .glass{
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        border-radius: 18px;
        box-shadow: 0 0 35px rgba(0,0,0,0.4);
    }

    /* --- Toast animation --- */
    @keyframes toast-slide {
        0% { opacity: 0; transform: translateX(30px); }
        100% { opacity: 1; transform: translateX(0); }
    }

    .toast {
        animation: toast-slide 0.6s ease-out forwards;
    }

    /* --- Loading Spinner --- */
    .spinner {
        border: 4px solid rgba(255,255,255,0.2);
        border-top: 4px solid var(--neon1);
        border-radius: 50%;
        width: 38px;
        height: 38px;
        animation: spin 0.7s linear infinite;
        margin: auto;
        margin-top: 20px;
    }

    @keyframes spin {
        100% { transform: rotate(360deg); }
    }

    .btn-neon{
        background: linear-gradient(90deg,var(--neon1),var(--neon2));
        padding: 12px 22px;
        border-radius: 10px;
        font-weight:700;
        color:#061126;
        position:relative;
    }

    .btn-neon:after{
        content:''; position:absolute; inset:0;
        filter:blur(10px); background:inherit;
        opacity:0.5; border-radius:10px; z-index:-1;
    }
</style>
</head>

<body>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-5 right-5 space-y-4 z-50"></div>

<div class="max-w-2xl mx-auto">

    <h1 class="text-4xl font-extrabold neon-text text-center mb-10">
        URL Scanner
    </h1>

    <div class="glass neon-border p-8">

        <form id="scanForm" method="POST" class="space-y-5">
            <label class="block text-sm text-white/70">Masukkan URL untuk diperiksa:</label>

            <input 
                type="url" 
                name="url" 
                required 
                placeholder="https://example.com/login"
                class="w-full px-4 py-3 rounded-lg bg-[#080a1b] border border-white/10 
                       focus:ring-2 focus:ring-[#00eaff55] outline-none"
            >

            <button type="submit" class="btn-neon">Scan URL</button>

            <!-- Loading Spinner -->
            <div id="loading" class="hidden">
                <div class="spinner"></div>
                <p class="mt-2 text-center text-white/70 text-sm">Sedang memproses...</p>
            </div>
        </form>

        <!-- Show JSON result -->
        <?php if ($submitted && $result !== null): ?>
            <div class="mt-6 text-xs text-white/40 overflow-hidden break-all">
                <pre class="whitespace-pre-wrap break-words">
<?= htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT)) ?>
                </pre>
            </div>
        <?php endif; ?>

    </div>
</div>


<!-- SCRIPT TO CONTROL LOADING + TOAST -->
<script>
// SHOW SPINNER WHEN SUBMITTED
document.getElementById("scanForm").addEventListener("submit", () => {
    document.getElementById("loading").classList.remove("hidden");
});

// CREATE TOAST
function showToast(type, message, desc="") {
    const toast = document.createElement("div");

    const bg = type === "danger" 
        ? "bg-[#260c12] border-l-4 border-red-500 text-red-300"
        : "bg-[#0d1f24] border-l-4 border-cyan-400 text-cyan-300";

    toast.className = `toast p-4 rounded-lg shadow-xl w-72 ${bg}`;

    toast.innerHTML = `
        <strong class="text-sm">${message}</strong>
        <div class="text-xs opacity-70 mt-1">${desc}</div>
    `;

    document.getElementById("toast-container").appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 4500);
}
</script>

<?php if ($submitted): ?>
<script>
<?php if ($error): ?>
    showToast("danger", "Terjadi Kesalahan!", "<?= htmlspecialchars($error) ?>");
<?php elseif ($result !== null): ?>
    <?php $prediction = strtolower($result["prediction"]); ?>
    <?php if ($prediction === "phishing"): ?>
        showToast("danger", "URL Phishing Terdeteksi!", "URL ini berbahaya atau mencurigakan.");
    <?php else: ?>
        showToast("safe", "URL Aman!", "Tidak ditemukan indikasi phishing.");
    <?php endif; ?>
<?php endif; ?>
</script>
<?php endif; ?>

</body>
</html>
