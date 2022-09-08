		</div>
		</div>
		<script src="<?php echo base_url("assets/admin/") ?>js/app.js"></script>
		<script>
			document.addEventListener("DOMContentLoaded", function(event) {
				// Datatables basic
				$('#datatables-basic').DataTable({
					responsive: true
				});
				// Datatables with Buttons
				var datatablesButtons = $('#datatables-buttons').DataTable({
					lengthChange: !1,
					buttons: ["copy", "print"],
					responsive: true
				});
				datatablesButtons.buttons().container().appendTo("#datatables-buttons_wrapper .col-md-6:eq(0)")
			});

			document.addEventListener("DOMContentLoaded", function(event) {
				// Initialize Select2 select box
				$('select[name="c_id"]').select2({
					allowClear: true,
					placeholder: 'Select Category...',
				}).change(function() {
					$(this).valid();
				});
				$('select[name="sc_id"]').select2({
					allowClear: true,
					placeholder: 'Select Sub Category...',
				}).change(function() {
					$(this).valid();
				});
				$('select[name="sscname"]').select2({
					allowClear: true,
					placeholder: 'Select Sub Sub Category...',
				}).change(function() {
					$(this).valid();
				});

				// Initialize validation
				$('#validation-form').validate({
					ignore: '.ignore, .select2-input',
					focusInvalid: false,
					rules: {

						'c_id': {
							required: true
						},
						'sc_id': {
							required: true
						},
						'sscname': {
							required: true
						},
					},



					// Errors
					errorPlacement: function errorPlacement(error, element) {
						var $parent = $(element).parents('.form-group');
						// Do not duplicate errors
						if ($parent.find('.jquery-validation-error').length) {
							return;
						}
						$parent.append(
							error.addClass('jquery-validation-error small form-text invalid-feedback')
						);
					},
					highlight: function(element) {
						var $el = $(element);
						var $parent = $el.parents('.form-group');
						$el.addClass('is-invalid');
						// Select2 and Tagsinput
						if ($el.hasClass('select2-hidden-accessible') || $el.attr('data-role') === 'tagsinput') {
							$el.parent().addClass('is-invalid');
						}

					},
					unhighlight: function(element) {
						$(element).parents('.form-group').find('.is-invalid').removeClass('is-invalid');
					}
				});
			});

			$(document).ready(function() {
				$("#hide").click(function() {
					$(".mydiv").hide(1000);
					$(".minus").hide(1000);
					$(".plus").show(1000);
				});
				$("#show").click(function() {
					$(".mydiv").show(1000);
					$(".minus").show(1000);
					$(".plus").hide(1000);
				});
			});

			document.addEventListener("DOMContentLoaded", function(event) {
				// Select2
				$('.select2').each(function() {
					$(this)
						.wrap('<div class="position-relative"></div>')
						.select2({
							dropdownParent: $(this).parent()
						});
				})

			});

			function showToast(msg, ty) {
				var message = msg;
				var title = '';
				var type = ty;
				toastr[type](message, title, {
					positionClass: 'toast-top-center',
					closeButton: 'checked',
					progressBar: 'checked',
					newestOnTop: 'checked',
					rtl: $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl',
					timeOut: '20000'
				});
			}
		</script>
		</body>

		</html>