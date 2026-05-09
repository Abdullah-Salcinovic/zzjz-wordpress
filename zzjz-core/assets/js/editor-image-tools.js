(function (wp) {
	if (!wp || !wp.plugins || !wp.editPost || !wp.element) {
		return;
	}

	const { registerPlugin } = wp.plugins;
	const { PluginDocumentSettingPanel } = wp.editPost;
	const { createElement: el, useState } = wp.element;
	const { Button, Notice, Spinner, TextareaControl } = wp.components;
	const { useDispatch, useSelect } = wp.data;
	const { __ } = wp.i18n;
	const apiFetch = wp.apiFetch;

	function RequirementRow({ requirement }) {
		const status = requirement.ok
			? __('Source OK', 'zzjz-core')
			: __('Too small', 'zzjz-core');

		const generated = requirement.generated
			? __('generated', 'zzjz-core')
			: __('missing size', 'zzjz-core');

		return el(
			'p',
			{ style: { margin: '6px 0' } },
			el('strong', {}, requirement.label + ': '),
			status +
				' — ' +
				requirement.width +
				'×' +
				requirement.height +
				' / ' +
				generated
		);
	}

	function ZZJZImageToolsPanel() {
		const allowedPostTypes = ['post', 'novost'];

		const postId = useSelect(function (select) {
			return select('core/editor').getCurrentPostId();
		}, []);

		const postType = useSelect(function (select) {
			return select('core/editor').getCurrentPostType();
		}, []);

		const featuredImageId = useSelect(function (select) {
			return select('core/editor').getEditedPostAttribute('featured_media');
		}, []);

		const meta = useSelect(function (select) {
			return select('core/editor').getEditedPostAttribute('meta') || {};
		}, []);

		const { editPost } = useDispatch('core/editor');

		const [result, setResult] = useState(null);
		const [error, setError] = useState('');
		const [isChecking, setIsChecking] = useState(false);
		const [isRegenerating, setIsRegenerating] = useState(false);

		if (allowedPostTypes.indexOf(postType) === -1) {
			return null;
		}

		function setPrompt(value) {
			editPost({
				meta: Object.assign({}, meta, {
					_zzjz_image_prompt: value,
				}),
			});
		}

		function checkImage() {
			setError('');
			setIsChecking(true);

			apiFetch({
				path: '/zzjz-core/v1/featured-image/' + postId + '/check',
			})
				.then(function (response) {
					setResult(response);
				})
				.catch(function (response) {
					setError(response.message || __('Image check failed.', 'zzjz-core'));
				})
				.finally(function () {
					setIsChecking(false);
				});
		}

		function regenerateImage() {
			setError('');
			setIsRegenerating(true);

			apiFetch({
				path: '/zzjz-core/v1/featured-image/' + postId + '/regenerate',
				method: 'POST',
			})
				.then(function (response) {
					setResult(response);
				})
				.catch(function (response) {
					setError(response.message || __('Regeneration failed.', 'zzjz-core'));
				})
				.finally(function () {
					setIsRegenerating(false);
				});
		}

		return el(
			PluginDocumentSettingPanel,
			{
				name: 'zzjz-image-tools',
				title: __('ZZJZ Image Tools', 'zzjz-core'),
				className: 'zzjz-image-tools-panel',
			},
			el(TextareaControl, {
				label: __('Image prompt / direction', 'zzjz-core'),
				help: __(
					'Use this for image editing notes, alt-text direction, or a future AI image prompt.',
					'zzjz-core'
				),
				value: meta._zzjz_image_prompt || '',
				onChange: setPrompt,
				rows: 5,
			}),

			!featuredImageId &&
				el(
					Notice,
					{ status: 'warning', isDismissible: false },
					__('Select a featured image first.', 'zzjz-core')
				),

			error &&
				el(
					Notice,
					{ status: 'error', isDismissible: true, onRemove: function () { setError(''); } },
					error
				),

			el(
				'div',
				{ style: { display: 'flex', gap: '8px', flexWrap: 'wrap', marginTop: '12px' } },
				el(
					Button,
					{
						variant: 'secondary',
						onClick: checkImage,
						disabled: !featuredImageId || isChecking,
					},
					isChecking ? el(Spinner) : __('Check image', 'zzjz-core')
				),
				el(
					Button,
					{
						variant: 'primary',
						onClick: regenerateImage,
						disabled: !featuredImageId || isRegenerating,
					},
					isRegenerating ? el(Spinner) : __('Regenerate sizes', 'zzjz-core')
				)
			),

			result &&
				result.hasImage &&
				el(
					'div',
					{ style: { marginTop: '12px' } },
					el(
						'p',
						{},
						el('strong', {}, __('Source:', 'zzjz-core') + ' '),
						result.width + '×' + result.height
					),
					el(RequirementRow, { requirement: result.requirements.hero }),
					el(RequirementRow, { requirement: result.requirements.card }),
					result.editImageUrl &&
						el(
							'p',
							{},
							el(
								'a',
								{
									href: result.editImageUrl,
									target: '_blank',
									rel: 'noopener noreferrer',
								},
								__('Open image details', 'zzjz-core')
							)
						)
				),

			result &&
				!result.hasImage &&
				el(
					'div',
					{ style: { marginTop: '12px' } },
					el(Notice, { status: 'info', isDismissible: false }, result.message)
				)
		);
	}

	registerPlugin('zzjz-image-tools', {
		render: ZZJZImageToolsPanel,
		icon: 'format-image',
	});
})(window.wp);