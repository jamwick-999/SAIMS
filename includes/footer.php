<!-- =========================================================
     TESDA SAIMS - FOOTER
========================================================= -->

<footer class="mt-5 py-4 border-top bg-white">

    <div class="container-fluid">

        <div class="text-center">

            <small class="text-muted">
                TESDA Scholarship Allocation and Implementation
                Monitoring System
            </small>

            <br>

            <small class="text-muted">
                © <?= date("Y") ?> TESDA SAIMS. All rights reserved.
            </small>

        </div>

    </div>

</footer>


<!-- =========================================================
     BOOTSTRAP JAVASCRIPT
========================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- =========================================================
     CHART.JS
     Required by dashboard charts
========================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/chart.js">
</script>


<!-- =========================================================
     OPTIONAL CUSTOM JAVASCRIPT
========================================================= -->

<script>
    document.addEventListener("DOMContentLoaded", function() {

        /*
        |--------------------------------------------------------------------------
        | Bootstrap Dropdowns
        |--------------------------------------------------------------------------
        | Bootstrap 5 automatically handles:
        | - Notification dropdown
        | - Profile dropdown
        |
        | No extra JavaScript is required.
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | AUTO DISMISS ALERTS
        |--------------------------------------------------------------------------
        */

        const alerts = document.querySelectorAll(
            ".alert.alert-dismissible"
        );

        alerts.forEach(function(alert) {

            setTimeout(function() {

                const closeButton =
                    alert.querySelector(".btn-close");

                if (closeButton) {
                    closeButton.click();
                }

            }, 5000);

        });

    });
</script>


<!-- =========================================================
     CLOSE BODY / HTML
========================================================= -->

</body>

</html>