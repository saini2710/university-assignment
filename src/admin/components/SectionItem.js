import { __ } from '@wordpress/i18n';

export default function SectionItem( {
	index,
	total,
	section,
	isDragging,
	onDragStart,
	onDragOver,
	onDrop,
	onDragEnd,
	onChange,
	onRemove,
	onMoveUp,
	onMoveDown,
} ) {
	const handleOpenMedia = () => {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		const frame = window.wp.media( {
			title: __( 'Select Section Image', 'university-programs' ),
			button: { text: __( 'Use this image', 'university-programs' ) },
			library: { type: 'image' },
			multiple: false,
		} );

		frame.on( 'select', () => {
			const attachment = frame.state().get( 'selection' ).first().toJSON();
			const selectedUrl =
				attachment.sizes && attachment.sizes.large
					? attachment.sizes.large.url
					: attachment.url;

			onChange( {
				image_id: attachment.id || 0,
				image_url: selectedUrl || '',
			} );
		} );

		frame.open();
	};

	const handleRemoveMedia = () => {
		onChange( {
			image_id: 0,
			image_url: '',
		} );
	};

	const headingLabel = section.title.trim()
		? section.title.trim()
		: `${ __( 'Section', 'university-programs' ) } ${ index + 1 }`;

	return (
		<div
			className={ `up-admin-row ${ isDragging ? 'is-dragging' : '' } ${
				section.isCollapsed ? 'is-collapsed' : ''
			}` }
			draggable
			onDragStart={ onDragStart }
			onDragOver={ onDragOver }
			onDrop={ onDrop }
			onDragEnd={ onDragEnd }
		>
			<div className="up-admin-row__header">
				<div className="up-admin-row__title-wrap">
					<span
						className="up-admin-row__drag"
						title={ __( 'Drag to reorder', 'university-programs' ) }
						aria-hidden="true"
					>
						&#8942;&#8942;
					</span>
					<span className="up-admin-row__index">#{ index + 1 }</span>
					<button
						type="button"
						className="up-admin-row__toggle-title"
						onClick={ () => onChange( { isCollapsed: ! section.isCollapsed } ) }
						aria-expanded={ ! section.isCollapsed }
					>
						{ headingLabel }
					</button>
				</div>

				<div className="up-admin-row__controls">
					<button
						type="button"
						className="up-admin-icon-btn"
						onClick={ onMoveUp }
						disabled={ index === 0 }
						aria-label={ __( 'Move section up', 'university-programs' ) }
						title={ __( 'Move up', 'university-programs' ) }
					>
						&#9650;
					</button>
					<button
						type="button"
						className="up-admin-icon-btn"
						onClick={ onMoveDown }
						disabled={ index === total - 1 }
						aria-label={ __( 'Move section down', 'university-programs' ) }
						title={ __( 'Move down', 'university-programs' ) }
					>
						&#9660;
					</button>
					<button
						type="button"
						className="up-admin-btn up-admin-btn--ghost up-admin-btn--sm"
						onClick={ () => onChange( { isCollapsed: ! section.isCollapsed } ) }
					>
						{ section.isCollapsed
							? __( 'Expand', 'university-programs' )
							: __( 'Collapse', 'university-programs' ) }
					</button>
					<button
						type="button"
						className="up-admin-btn up-admin-btn--danger up-admin-btn--sm"
						onClick={ onRemove }
					>
						{ __( 'Remove', 'university-programs' ) }
					</button>
				</div>
			</div>

			{ ! section.isCollapsed && (
				<div className="up-admin-row__body">
					<div className="up-admin-field">
						<label
							className="up-admin-label"
							htmlFor={ `up-sec-title-${ section.uid }` }
						>
							{ __( 'Section Title', 'university-programs' ) }
						</label>
						<input
							id={ `up-sec-title-${ section.uid }` }
							type="text"
							className="up-admin-input"
							value={ section.title }
							onChange={ ( e ) => onChange( { title: e.target.value } ) }
							placeholder={ __( 'e.g. Programme Structure & Core Modules', 'university-programs' ) }
						/>
					</div>

					<div className="up-admin-field">
						<label
							className="up-admin-label"
							htmlFor={ `up-sec-desc-${ section.uid }` }
						>
							{ __( 'Description', 'university-programs' ) }
						</label>
						<textarea
							id={ `up-sec-desc-${ section.uid }` }
							className="up-admin-textarea"
							rows={ 4 }
							value={ section.description }
							onChange={ ( e ) => onChange( { description: e.target.value } ) }
							placeholder={ __( 'Describe this section of the programme...', 'university-programs' ) }
						/>
					</div>

					<div className="up-admin-field">
						<span className="up-admin-label">
							{ __( 'Optional Image', 'university-programs' ) }
						</span>
						<div className="up-admin-media">
							{ section.image_url ? (
								<div className="up-admin-media__preview">
									<img
										src={ section.image_url }
										alt={ section.title || __( 'Section preview', 'university-programs' ) }
									/>
									<div className="up-admin-media__btns">
										<button
											type="button"
											className="up-admin-btn up-admin-btn--secondary up-admin-btn--sm"
											onClick={ handleOpenMedia }
										>
											{ __( 'Replace Image', 'university-programs' ) }
										</button>
										<button
											type="button"
											className="up-admin-btn up-admin-btn--danger up-admin-btn--sm"
											onClick={ handleRemoveMedia }
										>
											{ __( 'Remove Image', 'university-programs' ) }
										</button>
									</div>
								</div>
							) : (
								<button
									type="button"
									className="up-admin-media__dropzone"
									onClick={ handleOpenMedia }
								>
									<span>+ { __( 'Select Image from Media Library', 'university-programs' ) }</span>
								</button>
							) }
						</div>
					</div>
				</div>
			) }
		</div>
	);
}
