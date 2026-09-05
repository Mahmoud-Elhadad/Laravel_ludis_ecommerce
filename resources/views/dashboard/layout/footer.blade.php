 <footer class="footer px-4">
        <div>
          <a href="https://coreui.io">CoreUI</a>
          <a href="https://coreui.io/product/free-bootstrap-admin-template/">Bootstrap Admin Template</a>
          &copy; 2026 creativeLabs.
        </div>
        <div class="ms-auto">
          Powered by&nbsp;
          <a href="https://coreui.io/bootstrap/docs/">CoreUI UI Components</a>
        </div>
      </footer>
    </div>
    <!-- CoreUI and necessary plugins-->
    <script src="{{ asset("dashboard") }}/vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
    <script src="{{ asset("dashboard") }}/vendors/simplebar/js/simplebar.min.js"></script>

    <script>
      const header = document.querySelector("header.header");

      document.addEventListener("scroll", () => {
        if (header) {
          header.classList.toggle("shadow-sm", document.documentElement.scrollTop > 0);
        }
      });
    </script>
  <!-- Plugins and scripts required by this view-->
    <script src="{{ asset("dashboard") }}/vendors/chart.js/js/chart.umd.js"></script>
    <script src="{{ asset("dashboard") }}/vendors/@coreui/chartjs/js/coreui-chartjs.js"></script>
    <script src="{{ asset("dashboard") }}/vendors/@coreui/utils/js/index.js"></script>
    <script src="{{ asset("dashboard") }}/js/main.js"></script>
 <script>
      // Example starter JavaScript for disabling form submissions if there are invalid fields
      (function () {
        "use strict";
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll(".needs-validation");
        // Loop over them and prevent submission
        Array.prototype.slice.call(forms).forEach(function (form) {
          form.addEventListener(
            "submit",
            function (event) {
              if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
              }
              form.classList.add("was-validated");
            },
            false,
          );
        });
      })();
    </script>
 <script>
        window.ga = function() {
            ga.q.push(arguments)
        };
        ga.q = [];
        ga.l = +new Date;
        ga('create', 'UA-XXXXX-Y', 'auto');
        ga('send', 'pageview')
    </script>
    <script src="https://www.google-analytics.com/analytics.js" async defer></script>

    <!--====== Vendor Js ======-->
    <script src="{{ asset("dashboard") }}/js/vendor.js"></script>

    <!--====== jQuery Shopnav plugin ======-->
    <script src="{{ asset("dashboard") }}/js/jquery.shopnav.js"></script>



     <script>
        $(".ms_view").click(function(e){
          $(this).closest("tr").find("._view").html("SEEN");

          let id = $(this).attr("message_id");

          let _token = "{{ csrf_token() }}";

          $.ajax({
            url : "{{ route('update.message') }}" ,
            method : 'post' ,
            data : {
                id ,
                _token
            }, success:function(success){
                $(".unseen_ms").html(success)
            }
          })

        })

    </script>


</body>
</html>
