import { createRoot, render } from '@wordpress/element';
import ProgramMetaApp from './components/ProgramMetaApp';
import './admin.scss';

const rootEl = document.getElementById( 'university-program-meta-root' );
const hiddenInput = document.getElementById( 'university-program-meta-input' );

if ( rootEl && hiddenInput ) {
	let initialData = {
		academicYear: '',
		duration: '',
		contentSections: [],
	};

	try {
		const raw = rootEl.getAttribute( 'data-initial' );
		if ( raw ) {
			const parsed = JSON.parse( raw );
			if ( parsed && typeof parsed === 'object' ) {
				initialData = {
					academicYear: parsed.academicYear || '',
					duration: parsed.duration || '',
					contentSections: Array.isArray( parsed.contentSections )
						? parsed.contentSections
						: [],
				};
			}
		}
	} catch ( err ) {
		// Fall back to empty defaults when initial JSON is malformed.
	}

	const app = <ProgramMetaApp initialData={ initialData } hiddenInput={ hiddenInput } />;

	if ( typeof createRoot === 'function' ) {
		createRoot( rootEl ).render( app );
	} else {
		render( app, rootEl );
	}
}
