<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- Date Display -->
    <div>
        <span id="current-date" class="text-dark font-weight-bold text-left"></span>
    </div>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    </ul>
</nav>
<!-- /.navbar -->

<script>
    function updateDateTime() {
        const now = new Date();

        // Options for date formatting
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };

        // Format the date (adjust for Indonesian locale)
        const formattedDate = now.toLocaleDateString('id-ID', options);

        // Display in navbar
        document.getElementById('current-date').textContent = formattedDate;
    }

    // Update immediately
    updateDateTime();

    // Update every second (for live clock)
    setInterval(updateDateTime, 1000);
</script>
