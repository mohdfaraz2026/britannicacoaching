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
		</script>
		<script>
			document.addEventListener("DOMContentLoaded", function(event) {
				// Select2
				$('.select2').each(function() {
					$(this)
						.wrap('<div class="position-relative"></div>')
						.select2({
							// placeholder: 'Select value',
							dropdownParent: $(this).parent()
						});
				})
				$('.multiselect2').each(function() {
					$(this)
						.wrap('<div class="position-relative"></div>')
						.select2({
							placeholder: 'Select value',
							dropdownParent: $(this).parent()
						});
				})

				// Initialize validation
				$('#validation-form').validate({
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
		</script>
		<script>
			$(document).ready(function() {
				$("#hide").click(function() {
					$(".mydiv").hide();
					$(".minus").hide();
					$(".plus").show();
				});
				$("#show").click(function() {
					$(".mydiv").show();
					$(".minus").show();
					$(".plus").hide();
				});
			});
		</script>
		</body>

		</html>