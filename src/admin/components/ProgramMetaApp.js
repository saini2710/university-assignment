import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import SectionItem from './SectionItem';

const createEmptySection = () => ( {
	uid: `sec-${ Date.now() }-${ Math.random().toString( 36 ).slice( 2, 7 ) }`,
	title: '',
	description: '',
	image_id: 0,
	image_url: '',
	isCollapsed: false,
} );

export default function ProgramMetaApp( { initialData, hiddenInput } ) {
	const [ academicYear, setAcademicYear ] = useState( initialData.academicYear || '' );
	const [ duration, setDuration ] = useState( initialData.duration || '' );
	const [ sections, setSections ] = useState( () =>
		( initialData.contentSections || [] ).map( ( item, index ) => ( {
			uid: `sec-init-${ index }-${ Date.now() }`,
			title: item.title || '',
			description: item.description || '',
			image_id: Number( item.image_id ) || 0,
			image_url: item.image_url || '',
			isCollapsed: false,
		} ) )
	);
	const [ dragIndex, setDragIndex ] = useState( null );

	useEffect( () => {
		const serialized = JSON.stringify( {
			academicYear,
			duration,
			contentSections: sections.map( ( { title, description, image_id, image_url } ) => ( {
				title,
				description,
				image_id,
				image_url,
			} ) ),
		} );
		hiddenInput.value = serialized;
	}, [ academicYear, duration, sections, hiddenInput ] );

	const handleAddSection = () => {
		setSections( ( prev ) => [ ...prev, createEmptySection() ] );
	};

	const handleUpdateSection = ( index, updatedFields ) => {
		setSections( ( prev ) =>
			prev.map( ( item, idx ) => ( idx === index ? { ...item, ...updatedFields } : item ) )
		);
	};

	const handleRemoveSection = ( index ) => {
		setSections( ( prev ) => prev.filter( ( _, idx ) => idx !== index ) );
	};

	const handleMoveSection = ( fromIndex, toIndex ) => {
		if ( toIndex < 0 || toIndex >= sections.length || fromIndex === toIndex ) {
			return;
		}
		setSections( ( prev ) => {
			const next = [ ...prev ];
			const [ moved ] = next.splice( fromIndex, 1 );
			next.splice( toIndex, 0, moved );
			return next;
		} );
	};

	const handleToggleCollapseAll = ( collapsed ) => {
		setSections( ( prev ) => prev.map( ( item ) => ( { ...item, isCollapsed: collapsed } ) ) );
	};

	return (
		<div className="up-admin-panel">
			<div className="up-admin-panel__header">
				<div>
					<h2 className="up-admin-panel__title">
						{ __( 'Programme Metadata & Curriculum Sections', 'university-programs' ) }
					</h2>
					<p className="up-admin-panel__subtitle">
						{ __( 'Configure academic schedule details and structured content blocks.', 'university-programs' ) }
					</p>
				</div>
			</div>

			<div className="up-admin-card up-admin-card--meta">
				<div className="up-admin-grid">
					<div className="up-admin-field">
						<label className="up-admin-label" htmlFor="up-academic-year">
							{ __( 'Academic Year', 'university-programs' ) }
							<span className="up-admin-required">*</span>
						</label>
						<input
							id="up-academic-year"
							type="text"
							className="up-admin-input"
							value={ academicYear }
							onChange={ ( e ) => setAcademicYear( e.target.value ) }
							placeholder="2025-26"
							maxLength={ 32 }
						/>
						<span className="up-admin-hint">
							{ __( 'Example: 2025-26', 'university-programs' ) }
						</span>
					</div>

					<div className="up-admin-field">
						<label className="up-admin-label" htmlFor="up-duration">
							{ __( 'Duration', 'university-programs' ) }
							<span className="up-admin-required">*</span>
						</label>
						<input
							id="up-duration"
							type="text"
							className="up-admin-input"
							value={ duration }
							onChange={ ( e ) => setDuration( e.target.value ) }
							placeholder="3 Years"
							maxLength={ 48 }
						/>
						<span className="up-admin-hint">
							{ __( 'Example: 3 Years / 2 Years Full-time', 'university-programs' ) }
						</span>
					</div>
				</div>
			</div>

			<div className="up-admin-repeater">
				<div className="up-admin-repeater__bar">
					<div>
						<h3 className="up-admin-repeater__heading">
							{ __( 'Content Sections', 'university-programs' ) }
							<span className="up-admin-badge">{ sections.length }</span>
						</h3>
					</div>
					<div className="up-admin-repeater__actions">
						{ sections.length > 0 && (
							<>
								<button
									type="button"
									className="up-admin-btn up-admin-btn--ghost"
									onClick={ () => handleToggleCollapseAll( false ) }
								>
									{ __( 'Expand All', 'university-programs' ) }
								</button>
								<button
									type="button"
									className="up-admin-btn up-admin-btn--ghost"
									onClick={ () => handleToggleCollapseAll( true ) }
								>
									{ __( 'Collapse All', 'university-programs' ) }
								</button>
							</>
						) }
						<button
							type="button"
							className="up-admin-btn up-admin-btn--primary"
							onClick={ handleAddSection }
						>
							+ { __( 'Add Section', 'university-programs' ) }
						</button>
					</div>
				</div>

				{ sections.length === 0 ? (
					<div className="up-admin-empty">
						<p>
							{ __( 'No content sections added yet. Add sections like Overview, Modules, or Career Outcomes.', 'university-programs' ) }
						</p>
						<button
							type="button"
							className="up-admin-btn up-admin-btn--secondary"
							onClick={ handleAddSection }
						>
							+ { __( 'Add First Section', 'university-programs' ) }
						</button>
					</div>
				) : (
					<div className="up-admin-repeater__list">
						{ sections.map( ( section, index ) => (
							<SectionItem
								key={ section.uid }
								index={ index }
								total={ sections.length }
								section={ section }
								isDragging={ dragIndex === index }
								onDragStart={ () => setDragIndex( index ) }
								onDragOver={ ( e ) => e.preventDefault() }
								onDrop={ () => {
									if ( dragIndex !== null && dragIndex !== index ) {
										handleMoveSection( dragIndex, index );
									}
									setDragIndex( null );
								} }
								onDragEnd={ () => setDragIndex( null ) }
								onChange={ ( fields ) => handleUpdateSection( index, fields ) }
								onRemove={ () => handleRemoveSection( index ) }
								onMoveUp={ () => handleMoveSection( index, index - 1 ) }
								onMoveDown={ () => handleMoveSection( index, index + 1 ) }
							/>
						) ) }
					</div>
				) }
			</div>
		</div>
	);
}
