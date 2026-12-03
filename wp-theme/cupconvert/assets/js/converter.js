/**
 * CupConvert — vanilla JS converter engine. No jQuery, no build step.
 * Reads ingredient/unit data injected by PHP via wp_localize_script (cupconvertData).
 * Also mirrors the current calculation into the URL query string so a result
 * can be copied/shared as a link (?ingredient=...&amount=...&from=...&to=...).
 */
(function () {
	'use strict';

	var data = window.cupconvertData || { ingredients: {}, units: {} };
	var MLPC = data.units.ml_per_cup || 236.588;
	var TBSPPC = data.units.tbsp_per_cup || 16;
	var TSPPC = data.units.tsp_per_cup || 48;

	function toGrams( amount, unit, gramsPerCup ) {
		switch ( unit ) {
			case 'g': return amount;
			case 'oz': return amount * 28.3495; // mass ounce, not fluid ounce
			case 'cup': return amount * gramsPerCup;
			case 'ml': return amount * ( gramsPerCup / MLPC );
			case 'tbsp': return amount * ( gramsPerCup / TBSPPC );
			case 'tsp': return amount * ( gramsPerCup / TSPPC );
			default: return amount;
		}
	}

	function fromGrams( grams, unit, gramsPerCup ) {
		switch ( unit ) {
			case 'g': return grams;
			case 'oz': return grams / 28.3495;
			case 'cup': return grams / gramsPerCup;
			case 'ml': return grams / ( gramsPerCup / MLPC );
			case 'tbsp': return grams / ( gramsPerCup / TBSPPC );
			case 'tsp': return grams / ( gramsPerCup / TSPPC );
			default: return grams;
		}
	}

	function formatNumber( n ) {
		if ( ! isFinite( n ) ) return '0';
		return ( Math.round( n * 100 ) / 100 ).toString();
	}

	function unitLabel( unit ) {
		var map = { g: 'grams', cup: 'cups', ml: 'ml', oz: 'oz', tbsp: 'tbsp', tsp: 'tsp' };
		return map[ unit ] || unit;
	}

	function readUrlState() {
		var params = new URLSearchParams( window.location.search );
		return {
			ingredient: params.get( 'ingredient' ),
			amount: params.get( 'amount' ),
			from: params.get( 'from' ),
			to: params.get( 'to' ),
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
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var elIngredient = document.getElementById( 'cc-ingredient' );
		var elAmount = document.getElementById( 'cc-amount' );
		var elFromUnit = document.getElementById( 'cc-from-unit' );
		var elToUnit = document.getElementById( 'cc-to-unit' );
		var elResult = document.getElementById( 'cc-result' );
		var elResultUnit = document.getElementById( 'cc-result-unit' );
		var elSwap = document.getElementById( 'cc-swap' );
		var elCopy = document.getElementById( 'cc-copy' );

		if ( ! elIngredient || ! elAmount ) return; // Not on a page with the converter.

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

		function currentGramsPerCup() {
			var ing = data.ingredients[ elIngredient.value ];
			return ing ? ing.grams_per_cup : 125;
		}

		function recalculate() {
			var amount = parseFloat( elAmount.value );
			if ( isNaN( amount ) ) amount = 0;

			var gramsPerCup = currentGramsPerCup();
			var grams = toGrams( amount, elFromUnit.value, gramsPerCup );
			var result = fromGrams( grams, elToUnit.value, gramsPerCup );

			var ing = data.ingredients[ elIngredient.value ];
			var ingredientName = ing ? ing.label : '';

			elResult.textContent = formatNumber( result );
			elResultUnit.textContent = unitLabel( elToUnit.value ) + ' of ' + ingredientName;
			elCopy.dataset.copied = 'false';
			elCopy.textContent = 'Copy Result';

			writeUrlState( elIngredient.value, amount, elFromUnit.value, elToUnit.value );
		}

		elIngredient.addEventListener( 'change', recalculate );
		elAmount.addEventListener( 'input', recalculate );
		elFromUnit.addEventListener( 'change', recalculate );
		elToUnit.addEventListener( 'change', recalculate );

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
				var text = elResult.textContent + ' ' + elResultUnit.textContent;
				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( text ).then( function () {
						elCopy.dataset.copied = 'true';
						elCopy.textContent = 'Copied ✓';
					} );
				}
			} );
		}

		// Preset chips and ingredient-grid cards both just select an ingredient.
		document.querySelectorAll( '[data-ingredient]' ).forEach( function ( el ) {
			el.addEventListener( 'click', function () {
				var key = el.getAttribute( 'data-ingredient' );
				if ( data.ingredients[ key ] ) {
					elIngredient.value = key;
					recalculate();
					var converter = document.getElementById( 'converter' );
					if ( converter ) converter.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} );
		} );

		recalculate();

		// ---- Ingredient search + category filter (ingredient-grid.php) ----
		var searchInput = document.getElementById( 'cc-ingredient-search' );
		var cardsWrap = document.getElementById( 'cc-ingredient-cards' );
		var emptyMsg = document.getElementById( 'cc-ingredient-empty' );
		var categoryChips = document.querySelectorAll( '.category-chip' );
		var activeCategory = 'all';

		function applyIngredientFilter() {
			if ( ! cardsWrap ) return;
			var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
			var cards = cardsWrap.querySelectorAll( '.ingredient-card' );
			var visibleCount = 0;

			cards.forEach( function ( card ) {
				var matchesCategory = activeCategory === 'all' || card.getAttribute( 'data-category' ) === activeCategory;
				var matchesSearch = ! query || card.getAttribute( 'data-search' ).indexOf( query ) !== -1;
				var show = matchesCategory && matchesSearch;
				card.style.display = show ? '' : 'none';
				if ( show ) visibleCount++;
			} );

			if ( emptyMsg ) emptyMsg.hidden = visibleCount !== 0;
		}

		if ( searchInput ) {
			searchInput.addEventListener( 'input', applyIngredientFilter );
		}

		categoryChips.forEach( function ( chip ) {
			chip.addEventListener( 'click', function () {
				categoryChips.forEach( function ( c ) { c.classList.remove( 'is-active' ); } );
				chip.classList.add( 'is-active' );
				activeCategory = chip.getAttribute( 'data-category' );
				applyIngredientFilter();
			} );
		} );
	} );
})();
