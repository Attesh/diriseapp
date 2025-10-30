		<!-- BACK-TO-TOP -->
		<a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

		<!-- JQUERY JS -->
		<script src="{{ URL::asset('assets/plugins/jquery/jquery.min.js') }}"></script>

		<!-- BOOTSTRAP JS -->
		<script src="{{ URL::asset('assets/plugins/bootstrap/js/popper.min.js') }}"></script>
		<script src="{{ URL::asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

		<!-- SPARKLINE JS-->
		<script src="{{ URL::asset('assets/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>

		<!-- CHART-CIRCLE JS -->
		<script src="{{ URL::asset('assets/plugins/circle-progress/circle-progress.min.js') }}"></script>

		<!-- C3.JS CHART JS -->
		<script src="{{ URL::asset('assets/plugins/charts-c3/d3.v5.min.js') }}"></script>
		<script src="{{ URL::asset('assets/plugins/charts-c3/c3-chart.js') }}"></script>

		<!-- INPUT MASK JS-->
		<script src="{{ URL::asset('assets/plugins/input-mask/jquery.mask.min.js') }}"></script>

		<!-- SIDE-MENU JS-->
		<script src="{{ URL::asset('assets/plugins/sidemenu/sidemenu.js') }}"></script>

		<!-- SIDEBAR JS -->
		<script src="{{ URL::asset('assets/plugins/sidebar/sidebar.js') }}"></script>

		<!-- Perfect SCROLLBAR JS-->
		<script src="{{URL::asset('assets/plugins/p-scroll/perfect-scrollbar.js')}}"></script>
		<script src="{{URL::asset('assets/plugins/p-scroll/pscroll.js')}}"></script>

        @yield('js')

		<!--CUSTOM JS -->
		<script src="{{ URL::asset('assets/js/custom.js') }}"></script>

        <!-- Color Change JS -->
        <script src="{{URL::asset('assets/js/color-change.js')}}"></script>

        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script> -->

		<!-- Page level plugin JavaScript--><script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>

		<script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>

		<script>
			$(document).ready(function(){
				$('[data-toggle="tooltip"]').tooltip();   
			});
		</script>

<script>  
    function validationpassword() {  
      var pw = document.getElementById("password").value;  
       
      if(pw == "") {  
         document.getElementById("message").innerHTML = "Fill The Password!";  
         return false;  
      }       
      if(pw.length < 5) {  
         document.getElementById("message").innerHTML = "Length Must Be Atleast 5 Characters";  
         return false;  
      }     
      if(pw.length > 10) {  
         document.getElementById("message").innerHTML = "Length Must Not Exceed 10 Characters";  
         return false;  
      } else {  
        // alert("Password Is Correct");  
      }  
    }  
    </script>
<script>
    const togglePassword = document
        .querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
         // Toggle the type attribute using
        // getAttribure() method
        const type = password
            .getAttribute('type') === 'password' ?
            'text' : 'password';
        password.setAttribute('type', type);
        // Toggle the eye and bi-eye icon
        this.classList.toggle('bi-eye');
    });
</script>



