( () => {
	const config = window.universityProgramsConfig || {};
	const trackEndpoint = config.trackUrl;

	if ( ! trackEndpoint ) {
		return;
	}

	const sendEvent = ( payload ) => {
		try {
			const body = JSON.stringify( {
				page_url: window.location.pathname,
				payload,
			} );

			if ( navigator.sendBeacon ) {
				const blob = new Blob( [ body ], { type: 'application/json' } );
				if ( navigator.sendBeacon( trackEndpoint, blob ) ) {
					return;
				}
			}

			if ( window.fetch ) {
				window.fetch( trackEndpoint, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
					},
					body,
					keepalive: true,
				} ).catch( () => {} );
			}
		} catch ( err ) {
			// Never block navigation or break frontend UX on tracking failures.
		}
	};

	document.addEventListener(
		'click',
		( event ) => {
			if ( ! event.target || typeof event.target.closest !== 'function' ) {
				return;
			}

			const target = event.target.closest( '[data-track]' );
			if ( ! target ) {
				return;
			}

			const raw = target.getAttribute( 'data-track' );
			if ( ! raw ) {
				return;
			}

			try {
				const parsed = JSON.parse( raw );
				if ( parsed && typeof parsed === 'object' ) {
					sendEvent( parsed );
				}
			} catch ( err ) {
				// Ignore malformed JSON attributes safely.
			}
		},
		{ capture: true }
	);
} )();
