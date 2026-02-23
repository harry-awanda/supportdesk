<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SupportDesk App</title>
  
  <!-- Mengimpor Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column min-vh-100">
  
  <!-- Container utama -->
  <div class="container mt-5 flex-grow-1">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            {{ $title }} | SupportDesk App
          </div>
          <div class="card-body">
            @yield('content') <!-- Bagian konten dinamis -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer Sticky Bootstrap -->
  <footer class="mt-auto py-3 bg-light text-center">
    <div class="container">
      <p class="mb-0">&copy; {{ date('Y') }} SupportDesk App. All rights reserved.</p>
    </div>
  </footer>
  @include('layouts.toast-notification')
  
  <!-- Mengimpor Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var toastEl = document.querySelector(".toast");
      if (toastEl) {
        var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 3000 });
        toast.show();
      }
    });
  </script>
</body>
</html>