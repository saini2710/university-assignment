import './styles/main.scss';

document.addEventListener( 'DOMContentLoaded', () => {
	// Mobile navigation toggle.
	const navToggle = document.querySelector( '.site-header__toggle' );
	const navPanel = document.getElementById( 'site-nav-panel' );

	if ( navToggle && navPanel ) {
		navToggle.addEventListener( 'click', () => {
			const expanded = navToggle.getAttribute( 'aria-expanded' ) === 'true';
			navToggle.setAttribute( 'aria-expanded', String( ! expanded ) );
			navPanel.classList.toggle( 'is-open', ! expanded );
		} );
	}

	// Hero slideshow.
	const hero = document.querySelector( '.up-hero' );
	if ( hero ) {
		const slides = Array.from( hero.querySelectorAll( '.up-hero__slide' ) );
		const dots = Array.from( hero.querySelectorAll( '.up-hero__dot' ) );
		const prevBtn = hero.querySelector( '.up-hero__nav--prev' );
		const nextBtn = hero.querySelector( '.up-hero__nav--next' );
		let current = 0;

		const goToSlide = ( targetIndex ) => {
			if ( slides.length === 0 ) {
				return;
			}
			current = ( targetIndex + slides.length ) % slides.length;
			slides.forEach( ( slide, idx ) => {
				const active = idx === current;
				slide.classList.toggle( 'is-active', active );
				slide.setAttribute( 'aria-hidden', String( ! active ) );
			} );
			dots.forEach( ( dot, idx ) => {
				const active = idx === current;
				dot.classList.toggle( 'is-active', active );
				dot.setAttribute( 'aria-pressed', String( active ) );
			} );
		};

		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', () => goToSlide( current - 1 ) );
		}
		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', () => goToSlide( current + 1 ) );
		}
		dots.forEach( ( dot, idx ) => {
			dot.addEventListener( 'click', () => goToSlide( idx ) );
		} );
	}

	// Lead Form Modal & Thank You screen.
	const modal = document.getElementById( 'up-lead-modal' );
	const form = document.getElementById( 'up-lead-form' );
	const thankYou = document.getElementById( 'up-lead-thankyou' );
	const errorBox = document.getElementById( 'up-lead-form-error' );
	let lastFocused = null;

	if ( modal && form && thankYou ) {
		const levelSelect = form.querySelector( '#lead-level' );
		const programmeSelect = form.querySelector( '#lead-programme' );

		const openModal = ( trigger ) => {
			lastFocused = document.activeElement;
			form.hidden = false;
			thankYou.hidden = true;
			if ( errorBox ) {
				errorBox.hidden = true;
				errorBox.textContent = '';
			}

			if ( trigger ) {
				const progId = trigger.getAttribute( 'data-program-id' );
				const progLevel = trigger.getAttribute( 'data-program-level' );
				if ( progLevel && levelSelect ) {
					levelSelect.value = progLevel;
				}
				if ( progId && programmeSelect ) {
					programmeSelect.value = progId;
				}
			}

			modal.hidden = false;
			document.body.classList.add( 'has-modal-open' );
			const firstField = form.querySelector( 'select, input' );
			if ( firstField ) {
				firstField.focus();
			}
		};

		const closeModal = () => {
			modal.hidden = true;
			document.body.classList.remove( 'has-modal-open' );
			if ( lastFocused && typeof lastFocused.focus === 'function' ) {
				lastFocused.focus();
			}
		};

		document.addEventListener( 'click', ( event ) => {
			const opener = event.target.closest( '.js-open-lead-modal' );
			if ( opener ) {
				event.preventDefault();
				openModal( opener );
				return;
			}

			if ( event.target.closest( '[data-modal-close]' ) && modal.contains( event.target ) ) {
				closeModal();
			}
		} );

		document.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && ! modal.hidden ) {
				closeModal();
			}
		} );

		form.addEventListener( 'submit', ( event ) => {
			event.preventDefault();

			if ( ! form.checkValidity() ) {
				if ( errorBox ) {
					errorBox.textContent = 'Please complete all required fields before submitting.';
					errorBox.hidden = false;
				}
				const invalid = form.querySelector( ':invalid' );
				if ( invalid ) {
					invalid.focus();
				}
				return;
			}

			const submitBtn = form.querySelector( 'button[type="submit"]' );
			if ( submitBtn ) {
				submitBtn.disabled = true;
			}

			const config = window.universityProgramsConfig || {};
			const payload = {
				enquiring_as: form.enquiring_as.value,
				level: form.level.value,
				programme: form.programme.value,
				first_name: form.first_name.value.trim(),
				last_name: form.last_name.value.trim(),
				country: form.country.value,
				city: form.city.value,
				phone: form.phone.value.trim(),
				email: form.email.value.trim(),
			};

			const showSuccess = () => {
				form.reset();
				if ( form.phone ) {
					form.phone.value = '+91 ';
				}
				form.hidden = true;
				thankYou.hidden = false;
				if ( submitBtn ) {
					submitBtn.disabled = false;
				}
			};

			if ( ! config.leadUrl ) {
				showSuccess();
				return;
			}

			fetch( config.leadUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': config.restNonce || '',
				},
				body: JSON.stringify( payload ),
			} )
				.then( ( res ) => {
					if ( ! res.ok ) {
						throw new Error( 'Submission failed' );
					}
					showSuccess();
				} )
				.catch( () => {
					if ( errorBox ) {
						errorBox.textContent = 'Unable to submit your enquiry right now. Please check your details and try again.';
						errorBox.hidden = false;
					}
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}
				} );
		} );
	}
} );
