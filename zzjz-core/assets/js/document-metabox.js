(function ($) {
	'use strict';

	$(function () {
		var frame;
		var $urlField = $('#zzjz-document-url');
		var $selectButton = $('#zzjz-select-document');
		var $removeButton = $('#zzjz-remove-document');
		var $preview = $('#zzjz-document-preview');
		var $type = $('#zzjz-document-type');

		function getExtension(url) {
			var cleanUrl = url.split('?')[0].split('#')[0];
			var parts = cleanUrl.split('.');
			return parts.length > 1 ? parts.pop().toUpperCase() : '';
		}

		function updatePreview(url) {
			if (!url) {
				$preview.hide();
				$removeButton.hide();
				$type.text('');
				return;
			}

			$type.text(getExtension(url) || 'NEPOZNATO');
			$preview.show();
			$removeButton.show();
		}

		$selectButton.on('click', function (event) {
			event.preventDefault();

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: 'Odaberi dokument',
				button: {
					text: 'Koristi ovaj dokument'
				},
				multiple: false,
				library: {
					type: [
						'application/pdf',
						'application/msword',
						'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
						'application/vnd.ms-excel',
						'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
					]
				}
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();

				if (!attachment || !attachment.url) {
					return;
				}

				$urlField.val(attachment.url).trigger('change');
				updatePreview(attachment.url);
			});

			frame.open();
		});

		$removeButton.on('click', function (event) {
			event.preventDefault();

			$urlField.val('').trigger('change');
			updatePreview('');
		});

		$urlField.on('change keyup', function () {
			updatePreview($(this).val());
		});
	});
})(jQuery);