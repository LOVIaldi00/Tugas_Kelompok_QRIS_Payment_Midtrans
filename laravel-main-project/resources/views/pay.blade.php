<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pembayaran QRIS</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <style>
        /* Panel QRIS */
        #qrisBox {
            display: none;
            width: 320px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            text-align: center;
            background: #fafafa;
            margin-top: 20px;
        }

        #qrisImg {
            width: 260px;
            height: 260px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            background: #fff;
        }

        .sim-btn {
            display: inline-block;
            padding: 8px 14px;
            margin: 4px;
            border-radius: 6px;
            cursor: pointer;
            color: white;
        }
        .success-btn {
            background: #28a745;
        }
        .failed-btn {
            background: #dc3545;
        }
    </style>
</head>
<body>

<h2>Pembayaran QRIS Midtrans</h2>
<button id="payBtn">Bayar via QRIS</button>

<!-- PANEL QRIS -->
<div id="qrisBox">
    <h3>Scan QRIS Pembayaran</h3>
    <img id="qrisImg" src="" alt="QRIS akan muncul di sini">

    <p id="statusText"><b>Status:</b> Menunggu scan…</p>

    <br><b>Simulasi Pembayaran:</b><br>
    <button class="sim-btn success-btn" onclick="simSuccess()">Simulasi Sukses</button>
    <button class="sim-btn failed-btn" onclick="simFailed()">Simulasi Gagal</button>
</div>

<hr>




<script>
// Tombol untuk bayar via QRIS
document.getElementById("payBtn").addEventListener("click", function(){
    fetch("{{ route('create.qris') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ amount: 20000 })
    })
    .then(res => res.json())
    .then(data => {

        // Tampilkan panel QRIS
        document.getElementById("qrisBox").style.display = "block";

        // Jika via Snap (token)
        if (data.token) {
            snap.pay(data.token, {
                onPending: function(result){
                    // Ambil gambar QR dari result
                    document.getElementById("qrisImg").src = result.qr_url;
                }
            });
        }

        // Jika menggunakan URL
        if (data.actions) {
            const qrUrl = data.actions[0].url;
            document.getElementById("qrisImg").src = qrUrl;
        }

        document.getElementById("statusText").innerHTML = "<b>Status:</b> Menunggu pembayaran…";
    });
});


// ===================
// SIMULASI PEMBAYARAN
// ===================
function simSuccess() {
    document.getElementById("statusText").innerHTML =
        "<b>Status:</b> <span style='color:green'>Pembayaran Berhasil ✔</span>";

    alert("Simulasi Pembayaran Berhasil!");

    // Redirect kembali ke halaman pembayaran setelah 1 detik
    setTimeout(() => {
        window.location.href = "/pay";
    }, 1000);
}

function simFailed() {
    document.getElementById("statusText").innerHTML =
        "<b>Status:</b> <span style='color:red'>Pembayaran Gagal ✘</span>";

    alert("Simulasi Pembayaran Gagal!");

    // Redirect kembali ke halaman pembayaran setelah 1 detik
    setTimeout(() => {
        window.location.href = "/pay";
    }, 1000);
}
</script>

</body>
</html>
