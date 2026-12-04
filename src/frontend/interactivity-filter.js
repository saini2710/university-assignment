import { store, getContext } from '@wordpress/interactivity';

const config = window.universityProgramsConfig || {};

const syncBannerHeading = ( slug ) => {
	const headingMap = {
		all: 'Our Programmes',
		undergraduate: 'Undergraduate Programmes',
		postgraduate: 'Postgraduate Programmes',
	};
	const nextHeading = headingMap[ slug ] || 'Our Programmes';
	const h1 = document.querySelector( '.up-page-banner__heading h1' );
	if ( h1 ) {
		h1.textContent = nextHeading;
	}
	if ( document.title.includes( '–' ) || document.title.includes( '-' ) ) {
		const parts = document.title.split( /\s+[–-]\s+/ );
		if ( parts.length > 1 ) {
			document.title = `${ nextHeading } – ${ parts.slice( 1 ).join( ' – ' ) }`;
		}
	}
};

const { state } = store( 'programsFilter', {
	state: {
		get isLoading() {
			const ctx = getContext();
			return Boolean( ctx.isLoading );
		},
		get hasInteracted() {
			const ctx = getContext();
			return Boolean( ctx.hasInteracted );
		},
		get showStatic() {
			const ctx = getContext();
			return ! ctx.isLoading && ! ctx.hasInteracted;
		},
		get showDynamic() {
			const ctx = getContext();
			return ! ctx.isLoading && Boolean( ctx.hasInteracted ) && Array.isArray( ctx.dynamicSections ) && ctx.dynamicSections.some( ( sec ) => sec.cards && sec.cards.length > 0 );
		},
		get isEmpty() {
			const ctx = getContext();
			if ( ctx.isLoading ) {
				return false;
			}
			if ( ! ctx.hasInteracted ) {
				return false;
			}
			const sections = ctx.dynamicSections || [];
			return ! sections.some( ( sec ) => Array.isArray( sec.cards ) && sec.cards.length > 0 );
		},
		get dynamicSections() {
			const ctx = getContext();
			return Array.isArray( ctx.dynamicSections ) ? ctx.dynamicSections : [];
		},
		get showGroupHeading() {
			const ctx = getContext();
			return ctx.activeTerm === 'all';
		},
		get isFilterActive() {
			const ctx = getContext();
			return ctx.activeTerm === ctx.filterSlug;
		},
		get filterAriaCurrent() {
			const ctx = getContext();
			return ctx.activeTerm === ctx.filterSlug ? 'page' : 'false';
		},
	},
	actions: {
		*filter( event ) {
			event.preventDefault();
			const ctx = getContext();
			const nextTerm = ctx.filterSlug || 'all';
			const nextUrl = ctx.filterUrl || window.location.href;

			if ( ctx.activeTerm === nextTerm && ctx.hasInteracted ) {
				return;
			}

			ctx.activeTerm = nextTerm;
			ctx.hasInteracted = true;
			ctx.isLoading = true;
			ctx.hasError = false;

			if ( window.history && typeof window.history.pushState === 'function' ) {
				window.history.pushState( { term: nextTerm }, '', nextUrl );
			}
			syncBannerHeading( nextTerm );

			try {
				const listBase = config.listUrl || '/wp-json/programs/v1/list';
				const sep = listBase.includes( '?' ) ? '&' : '?';
				const response = yield fetch( `${ listBase }${ sep }term=${ encodeURIComponent( nextTerm ) }` );
				if ( ! response.ok ) {
					throw new Error( 'Failed to load programmes' );
				}
				const data = yield response.json();
				ctx.dynamicSections = Array.isArray( data.sections ) ? data.sections : [];
			} catch ( err ) {
				ctx.hasError = true;
				ctx.dynamicSections = [];
			} finally {
				ctx.isLoading = false;
			}
		},
	},
	callbacks: {
		init() {
			const ctx = getContext();
			window.addEventListener( 'popstate', async () => {
				const path = window.location.pathname.replace( /\/+$/, '' );
				let slug = 'all';
				if ( path.endsWith( '/undergraduate' ) ) {
					slug = 'undergraduate';
				} else if ( path.endsWith( '/postgraduate' ) ) {
					slug = 'postgraduate';
				}

				ctx.activeTerm = slug;
				ctx.hasInteracted = true;
				ctx.isLoading = true;
				syncBannerHeading( slug );

				try {
					const listBase = config.listUrl || '/wp-json/programs/v1/list';
					const sep = listBase.includes( '?' ) ? '&' : '?';
					const response = await fetch( `${ listBase }${ sep }term=${ encodeURIComponent( slug ) }` );
					const data = await response.json();
					ctx.dynamicSections = Array.isArray( data.sections ) ? data.sections : [];
				} catch ( err ) {
					ctx.dynamicSections = [];
				} finally {
					ctx.isLoading = false;
				}
			} );
		},
	},
} );
