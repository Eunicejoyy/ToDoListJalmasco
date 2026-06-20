// Small frontend helpers for the Todos page
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('form input[name="_method"]').forEach(function (input) {
		if (input.value && input.value.toUpperCase() === 'DELETE') {
			var form = input.closest('form');
			if (form) {
				form.addEventListener('submit', function (e) {
					if (!confirm('Delete this todo?')) {
						e.preventDefault();
					}
				});
			}
		}
	});
});

