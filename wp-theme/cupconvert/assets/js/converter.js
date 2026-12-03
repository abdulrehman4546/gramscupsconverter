/**
 * CupConvert — vanilla JS converter engine. No jQuery, no build step.
 * Reads ingredient/unit/cup-standard data injected by PHP via
 * wp_localize_script (cupconvertData). Also mirrors the current
 * calculation into the URL query string so a result can be copied/shared
 * as a link (?ingredient=&amount=&from=&to=).
 */
(function () {
	'use strict';

	var data = window.cupconvertData || { ingredients: {}, units: {}, cupStandards: {}, convertBase: '/convert/' };
	var TBSPPC = data.units.tbsp_per_cup || 16;
	var TSPPC = data.units.tsp_per_cup || 48;
	var CATEGORY_LABELS = {
		'baking': 'Baking & Flours',
		'sweeteners': 'Sweeteners',
		'dairy-fats': 'Dairy & Fats',
		'liquids': 'Liquids'
	};

	function currentMlPerCup( standardKey ) {
		var standard = data.cupStandards[ standardKey ];
		return standard ? standard.ml : 236.588;
	}

	/**
	 * Effective grams-per-cup for the SELECTED cup standard. Every
	 * ingredient's density in ingredients-data.php is per US Customary
	 * cup (236.588 ml); treating that as a density (g/ml) and rescaling
	 * by the chosen standard's volume gives the effective figure.
	 */
	function effectiveGramsPerCup( baseGramsPerCup, standardKey ) {
		var mlpc = currentMlPerCup( standardKey );
		return baseGramsPerCup * ( mlpc / 236.588 );
	}

	function toGrams( amount, unit, gramsPerCup, mlpc ) {
		switch ( unit ) {
			case 'g': return amount;
			case 'oz': return amount * 28.3495; // mass ounce, not fluid ounce
			case 'cup': return amount * gramsPerCup;
			case 'ml': return amount * ( gramsPerCup / mlpc );
			case 'tbsp': return amount * ( gramsPerCup / TBSPPC );
			case 'tsp': return amount * ( gramsPerCup / TSPPC );
			default: return amount;
		}
	}

	function fromGrams( grams, unit, gramsPerCup, mlpc ) {
		switch ( unit ) {
			case 'g': return grams;
			case 'oz': return grams / 28.3495;
			case 'cup': return grams / gramsPerCup;
			case 'ml': return grams / ( gramsPerCup / mlpc );
			case 'tbsp': return grams / ( gramsPerCup / TBSPPC );
			case 'tsp': return grams / ( gramsPerCup / TSPPC );
			default: return grams;
		}
	}

	function formatNumber( n, decimals ) {
		if ( ! isFinite( n ) ) return '0';
		var factor = Math.pow( 10, decimals || 2 );
		return ( Math.round( n * factor ) / factor ).toString();
	}

	function unitLabel( unit ) {
		var map = { g: 'grams', cup: 'cups', ml: 'ml', oz: 'oz', tbsp: 'tbsp', tsp: 'tsp' };
		return map[ unit ] || unit;
	}

	/**
	 * Nearest-eighth fraction display for a cup amount, e.g. 1.66 -> "1 ⅔".
	 * Falls back to the plain decimal for non-cup units (fractions only
	 * make sense for cups in a kitchen context).
	 */
	var EIGHTHS = [ '', '⅛', '¼', '⅜', '½', '⅝', '¾', '⅞' ];
	function toFraction( value ) {
		var whole = Math.floor( value );
		var frac = value - whole;
		var eighths = Math.round( frac * 8 );
		if ( eighths === 8 ) { whole += 1; eighths = 0; }
		var fracStr = EIGHTHS[ eighths ];
		if ( whole === 0 && fracStr ) return fracStr;
		if ( ! fracStr ) return String( whole );
		return whole + ' ' + fracStr;
	}

	function readUrlState() {
		var params = new URLSearchParams( window.location.search );
		return {
			ingredient: params.get( 'ingredient' ),
			amount: params.get( 'amount' ),
			from: params.get( 'from' ),
			to: params.get( 'to' )
		};
	}

	function writeUrlState( ingredient, amount, from, to ) {
		if ( ! window.history || ! window.history.replaceState ) return;
		var params = new URLSearchParams( window.location.search );
		params.set( 'ingredient', ingredient );
		params.set( 'amount', amount );
		params.set( 'from', from );
		params.set( 'to', to );
		var newUrl = window.location.pathname + '?' + params.toString() + window.location.hash;
		window.history.replaceState( null, '', newUrl );
		return newUrl;
	}

	document.addEventListener( 'DOMContentLoaded', function () {

		/* ============================================================
		 * Main converter (two-column hero card)
		 * ============================================================ */
		var elIngredient = document.getElementById( 'cc-ingredient' );
		var elAmount = document.getElementById( 'cc-amount' );
		var elFromUnit = document.getElementById( 'cc-from-unit' );
		var elToUnit = document.getElementById( 'cc-to-unit' );
		var elCupStandard = document.getElementById( 'cc-cup-standard' );
		var elSwap = document.getElementById( 'cc-swap' );
		var elCopy = document.getElementById( 'cc-copy' );
		var elShare = document.getElementById( 'cc-share' );
		var elMinus = document.getElementById( 'cc-amount-minus' );
		var elPlus = document.getElementById( 'cc-amount-plus' );
		var elCategoryBadge = document.getElementById( 'cc-ingredient-category' );
		var elVerifiedBadge = document.getElementById( 'cc-ingredient-verified' );

		var elFraction = document.getElementById( 'cc-result-fraction' );
		var elDecimal = document.getElementById( 'cc-result-decimal' );
		var elSecTbsp = document.getElementById( 'cc-sec-tbsp' );
		var elSecMl = document.getElementById( 'cc-sec-ml' );
		var elSecOz = document.getElementById( 'cc-sec-oz' );
		var elAccuracyNote = document.getElementById( 'cc-accuracy-note' );

		var hasConverter = !! ( elIngredient && elAmount );

		if ( hasConverter ) {
			// Restore state from a shared link, if present.
			var urlState = readUrlState();
			if ( urlState.ingredient && data.ingredients[ urlState.ingredient ] ) {
				elIngredient.value = urlState.ingredient;
			}
			if ( urlState.amount && ! isNaN( parseFloat( urlState.amount ) ) ) {
				elAmount.value = urlState.amount;
			}
			if ( urlState.from ) elFromUnit.value = urlState.from;
			if ( urlState.to ) elToUnit.value = urlState.to;
		}

		function currentGramsPerCup() {
			var ing = data.ingredients[ elIngredient.value ];
			var base = ing ? ing.grams_per_cup : 125;
			var standard = elCupStandard ? elCupStandard.value : 'us-customary';
			return effectiveGramsPerCup( base, standard );
		}

		function updateIngredientMeta() {
			if ( ! elCategoryBadge ) return;
			var ing = data.ingredients[ elIngredient.value ];
			if ( ! ing ) return;
			elCategoryBadge.textContent = CATEGORY_LABELS[ ing.category ] || ing.category;
			if ( elVerifiedBadge ) {
				if ( ing.verified ) {
					elVerifiedBadge.textContent = 'checked against USDA data';
					elVerifiedBadge.className = 'verified';
				} else {
					elVerifiedBadge.textContent = 'estimate, not yet checked';
					elVerifiedBadge.className = 'unverified';
				}
			}
			if ( elAccuracyNote ) {
				elAccuracyNote.textContent = ing.note || '';
			}
		}

		function recalculate() {
			if ( ! hasConverter ) return;

			var amount = parseFloat( elAmount.value );
			if ( isNaN( amount ) ) amount = 0;

			var gramsPerCup = currentGramsPerCup();
			var mlpc = currentMlPerCup( elCupStandard ? elCupStandard.value : 'us-customary' );
			var grams = toGrams( amount, elFromUnit.value, gramsPerCup, mlpc );
			var result = fromGrams( grams, elToUnit.value, gramsPerCup, mlpc );

			var ing = data.ingredients[ elIngredient.value ];
			var ingredientName = ing ? ing.label : '';

			if ( elFraction ) {
				if ( elToUnit.value === 'cup' ) {
					elFraction.textContent = toFraction( result ) + ' cups';
				} else {
					elFraction.textContent = formatNumber( result ) + ' ' + unitLabel( elToUnit.value );
				}
			}
			if ( elDecimal ) {
				elDecimal.textContent = formatNumber( result, 2 ) + ' ' + unitLabel( elToUnit.value ) + ' of ' + ingredientName;
			}

			// Secondary equivalents are always shown in tbsp / ml / oz,
			// regardless of what "to unit" the user picked.
			if ( elSecTbsp ) elSecTbsp.textContent = formatNumber( fromGrams( grams, 'tbsp', gramsPerCup, mlpc ), 1 );
			if ( elSecMl ) elSecMl.textContent = formatNumber( fromGrams( grams, 'ml', gramsPerCup, mlpc ), 1 );
			if ( elSecOz ) elSecOz.textContent = formatNumber( fromGrams( grams, 'oz', gramsPerCup, mlpc ), 1 );

			if ( elCopy ) { elCopy.dataset.copied = 'false'; elCopy.textContent = 'Copy Result'; }
			if ( elShare ) { elShare.dataset.copied = 'false'; elShare.textContent = 'Copy Share Link'; }

			writeUrlState( elIngredient.value, amount, elFromUnit.value, elToUnit.value );
			updateDensityBars( grams );
		}

		if ( hasConverter ) {
			elIngredient.addEventListener( 'change', function () { updateIngredientMeta(); recalculate(); } );
			elAmount.addEventListener( 'input', recalculate );
			elFromUnit.addEventListener( 'change', recalculate );
			elToUnit.addEventListener( 'change', recalculate );
			if ( elCupStandard ) elCupStandard.addEventListener( 'change', recalculate );

			if ( elMinus ) elMinus.addEventListener( 'click', function () {
				var v = parseFloat( elAmount.value ) || 0;
				elAmount.value = formatNumber( Math.max( 0, v - 10 ), 2 );
				recalculate();
			} );
			if ( elPlus ) elPlus.addEventListener( 'click', function () {
				var v = parseFloat( elAmount.value ) || 0;
				elAmount.value = formatNumber( v + 10, 2 );
				recalculate();
			} );

			document.querySelectorAll( '.amount-chip' ).forEach( function ( chip ) {
				chip.addEventListener( 'click', function () {
					document.querySelectorAll( '.amount-chip' ).forEach( function ( c ) { c.classList.remove( 'is-active' ); } );
					chip.classList.add( 'is-active' );
					elAmount.value = chip.getAttribute( 'data-amount' );
					elFromUnit.value = 'g';
					recalculate();
				} );
			} );

			if ( elSwap ) {
				elSwap.addEventListener( 'click', function () {
					var fromVal = elFromUnit.value;
					elFromUnit.value = elToUnit.value;
					elToUnit.value = fromVal;
					recalculate();
				} );
			}

			if ( elCopy ) {
				elCopy.addEventListener( 'click', function () {
					var text = ( elDecimal ? elDecimal.textContent : '' );
					if ( navigator.clipboard && navigator.clipboard.writeText ) {
						navigator.clipboard.writeText( text ).then( function () {
							elCopy.dataset.copied = 'true';
							elCopy.textContent = 'Copied ✓';
						} );
					}
				} );
			}

			if ( elShare ) {
				elShare.addEventListener( 'click', function () {
					var url = window.location.origin + writeUrlState( elIngredient.value, elAmount.value, elFromUnit.value, elToUnit.value );
					if ( navigator.clipboard && navigator.clipboard.writeText ) {
						navigator.clipboard.writeText( url ).then( function () {
							elShare.dataset.copied = 'true';
							elShare.textContent = 'Link Copied ✓';
						} );
					}
				} );
			}

			// Preset chips (ingredient shortcuts) and ingredient-grid cards
			// both just select an ingredient and jump back to the converter.
			document.querySelectorAll( '[data-ingredient]' ).forEach( function ( el ) {
				el.addEventListener( 'click', function ( e ) {
					// Ingredient-grid cards contain a real <a class="ingredient-card-link">
					// to their /convert/ page — let that link navigate normally
					// instead of also triggering inline selection.
					if ( e.target && e.target.closest && e.target.closest( '.ingredient-card-link' ) ) {
						return;
					}
					var key = el.getAttribute( 'data-ingredient' );
					if ( data.ingredients[ key ] ) {
						elIngredient.value = key;
						updateIngredientMeta();
						recalculate();
						var converter = document.getElementById( 'converter' );
						if ( converter ) converter.scrollIntoView( { behavior: 'smooth', block: 'start' } );
					}
				} );
				// Keyboard support for the div[role="button"] ingredient cards.
				el.addEventListener( 'keydown', function ( e ) {
					if ( e.key === 'Enter' || e.key === ' ' ) {
						e.preventDefault();
						el.click();
					}
				} );
			} );

			// Sidebar "Popular Converters" shortcuts: set a from/to unit pair
			// and jump to the converter.
			document.querySelectorAll( '[data-preset-from]' ).forEach( function ( el ) {
				el.addEventListener( 'click', function () {
					elFromUnit.value = el.getAttribute( 'data-preset-from' );
					elToUnit.value = el.getAttribute( 'data-preset-to' );
					recalculate();
					var converter = document.getElementById( 'converter' );
					if ( converter ) converter.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				} );
			} );

			updateIngredientMeta();
			recalculate();
		}

		/* ============================================================
		 * "One Weight, Many Volumes" density comparison bars
		 * ============================================================ */
		function updateDensityBars( currentGrams ) {
			var rows = document.querySelectorAll( '#cc-density-rows .density-row' );
			if ( ! rows.length ) return;

			var volumes = [];
			rows.forEach( function ( row ) {
				var gpc = parseFloat( row.getAttribute( 'data-grams-per-cup' ) ) || 1;
				volumes.push( currentGrams / gpc );
			} );
			var max = Math.max.apply( null, volumes.concat( [ 0.0001 ] ) );

			rows.forEach( function ( row, i ) {
				var pct = Math.min( 100, ( volumes[ i ] / max ) * 100 );
				var fill = row.querySelector( '.density-fill' );
				var value = row.querySelector( '.density-value' );
				if ( fill ) fill.style.width = pct + '%';
				if ( value ) value.textContent = formatNumber( volumes[ i ], 2 ) + ' c';
			} );
		}

		/* ============================================================
		 * Ingredient search + category filter (ingredient-grid.php)
		 * ============================================================ */
		var searchInput = document.getElementById( 'cc-ingredient-search' );
		var cardsWrap = document.getElementById( 'cc-ingredient-cards' );
		var emptyMsg = document.getElementById( 'cc-ingredient-empty' );
		var categoryChips = document.querySelectorAll( '.category-chip' );
		var activeCategory = 'all';

		function applyIngredientFilter() {
			if ( ! cardsWrap ) return;
			var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
			var sections = cardsWrap.querySelectorAll( '.directory-category' );
			var visibleCount = 0;

			sections.forEach( function ( section ) {
				var sectionCategory = section.getAttribute( 'data-category-section' );
				var sectionMatches = activeCategory === 'all' || sectionCategory === activeCategory;
				var cards = section.querySelectorAll( '.ingredient-card' );
				var sectionVisible = 0;

				cards.forEach( function ( card ) {
					var matchesSearch = ! query || card.getAttribute( 'data-search' ).indexOf( query ) !== -1;
					var show = sectionMatches && matchesSearch;
					card.style.display = show ? '' : 'none';
					if ( show ) { sectionVisible++; visibleCount++; }
				} );

				section.style.display = sectionVisible > 0 ? '' : 'none';
			} );

			if ( emptyMsg ) emptyMsg.hidden = visibleCount !== 0;
		}

		if ( searchInput ) searchInput.addEventListener( 'input', applyIngredientFilter );
		var sidebarSearch = document.getElementById( 'cc-sidebar-search' );
		if ( sidebarSearch && searchInput ) {
			sidebarSearch.addEventListener( 'input', function () {
				searchInput.value = sidebarSearch.value;
				applyIngredientFilter();
				var popular = document.getElementById( 'popular' );
				if ( popular && sidebarSearch.value.trim() ) popular.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			} );
		}

		categoryChips.forEach( function ( chip ) {
			chip.addEventListener( 'click', function () {
				categoryChips.forEach( function ( c ) { c.classList.remove( 'is-active' ); } );
				chip.classList.add( 'is-active' );
				activeCategory = chip.getAttribute( 'data-category' );
				applyIngredientFilter();
			} );
		} );

		/* ============================================================
		 * Recipe scaler
		 * ============================================================ */
		var scaleRowsWrap = document.getElementById( 'cc-scale-rows' );
		var scaleMultiplierBtns = document.querySelectorAll( '.scale-multiplier' );
		var scaleAddRowBtn = document.getElementById( 'cc-scale-add-row' );
		var currentMultiplier = 1;

		function recalcScaleRows() {
			if ( ! scaleRowsWrap ) return;
			scaleRowsWrap.querySelectorAll( '.scale-row' ).forEach( function ( row ) {
				var baseInput = row.querySelector( '.scale-base-amount' );
				var unitSelect = row.querySelector( '.scale-unit' );
				var output = row.querySelector( '.scaled-output' );
				if ( ! baseInput || ! output ) return;
				var base = parseFloat( baseInput.value ) || 0;
				var scaled = base * currentMultiplier;
				output.textContent = formatNumber( scaled, 2 ) + ' ' + ( unitSelect ? unitSelect.value : 'g' );
			} );
		}

		if ( scaleRowsWrap ) {
			scaleMultiplierBtns.forEach( function ( btn ) {
				btn.addEventListener( 'click', function () {
					scaleMultiplierBtns.forEach( function ( b ) { b.classList.remove( 'is-active' ); } );
					btn.classList.add( 'is-active' );
					currentMultiplier = parseFloat( btn.getAttribute( 'data-multiplier' ) ) || 1;
					recalcScaleRows();
				} );
			} );

			scaleRowsWrap.addEventListener( 'input', function ( e ) {
				if ( e.target.classList.contains( 'scale-base-amount' ) ) recalcScaleRows();
			} );
			scaleRowsWrap.addEventListener( 'change', function ( e ) {
				if ( e.target.classList.contains( 'scale-unit' ) ) recalcScaleRows();
			} );

			if ( scaleAddRowBtn ) {
				scaleAddRowBtn.addEventListener( 'click', function () {
					var row = document.createElement( 'div' );
					row.className = 'scale-row';
					row.innerHTML =
						'<input type="text" class="scale-ingredient-name" value="" placeholder="Ingredient" aria-label="Ingredient name">' +
						'<input type="number" class="scale-base-amount" value="0" min="0" step="any" aria-label="Base amount">' +
						'<select class="scale-unit" aria-label="Unit"><option value="g">g</option><option value="cup">cup</option><option value="ml">ml</option><option value="tbsp">tbsp</option><option value="tsp">tsp</option></select>' +
						'<span class="scaled-output">0 g</span>' +
						'<button type="button" class="scale-row-remove" aria-label="Remove row">×</button>';
					scaleRowsWrap.appendChild( row );
					row.querySelector( '.scale-row-remove' ).addEventListener( 'click', function () {
						row.remove();
					} );
				} );
			}

			recalcScaleRows();
		}

		/* ============================================================
		 * Oven temperature mini-converter (°C <-> °F, plain linear formula)
		 * ============================================================ */
		var ovenC = document.getElementById( 'cc-oven-c' );
		var ovenF = document.getElementById( 'cc-oven-f' );
		var ovenSwap = document.getElementById( 'cc-oven-swap' );

		if ( ovenC && ovenF ) {
			ovenC.addEventListener( 'input', function () {
				var c = parseFloat( ovenC.value );
				if ( isNaN( c ) ) return;
				ovenF.value = formatNumber( c * 9 / 5 + 32, 0 );
			} );
			ovenF.addEventListener( 'input', function () {
				var f = parseFloat( ovenF.value );
				if ( isNaN( f ) ) return;
				ovenC.value = formatNumber( ( f - 32 ) * 5 / 9, 0 );
			} );
			if ( ovenSwap ) {
				ovenSwap.addEventListener( 'click', function () {
					// Nothing to "swap" structurally (both fields stay synced live);
					// this just nudges Celsius to re-derive Fahrenheit from itself.
					ovenC.dispatchEvent( new Event( 'input' ) );
				} );
			}
		}

	} );
})();
