/**
 * External dependencies
 */
import { act, forwardRef } from 'react';
import { describe, expect, it, vi } from 'vitest';

/**
 * WordPress dependencies
 */
import { createReduxStore, createRegistry } from '@wordpress/data';

/**
 * Internal dependencies
 */
import LocationEdit from '../edit';
import { renderWithRegistry } from '../../../test-utils/render-hook';

const richText = vi.hoisted( () => ( { props: null } ) );

vi.mock( '@wordpress/block-editor', () => ( {
	store: 'core/block-editor',
	useBlockProps: () => ( {} ),
	BlockControls: ( { children } ) => children,
	HeadingLevelDropdown: () => null,
	RichText: forwardRef( ( props, ref ) => {
		richText.props = props;
		return <span ref={ ref } />;
	} ),
} ) );
vi.mock( '@wordpress/components', () => ( {
	ToolbarButton: ( { label, onClick } ) => (
		<button onClick={ onClick }>{ label }</button>
	),
} ) );
vi.mock( '../../../block-editor/hooks', () => ( {
	useReportContext: ( context ) => context,
} ) );
vi.mock( '../../../block-editor/components/search-location-modal', () => ( {
	default: () => null,
} ) );
vi.mock( '../inspector', () => ( { default: () => null } ) );

const PARIS = { latitude: '48.86', longitude: '2.35', name: 'Paris' };

function renderEdit( location ) {
	const updateBlockAttributes = vi.fn( () => ( { type: 'UPDATE' } ) );
	const registry = createRegistry();
	registry.register(
		createReduxStore( 'core/block-editor', {
			reducer: ( state = {} ) => state,
			actions: { updateBlockAttributes },
			selectors: { getBlockParentsByBlockName: () => [ 'report' ] },
		} )
	);
	const edit = ( nextLocation ) => (
		<LocationEdit
			clientId="location"
			context={ { 'elio/reportLocation': nextLocation } }
			attributes={ {} }
			setAttributes={ () => {} }
			isSelected
		/>
	);
	const { container, rerender } = renderWithRegistry(
		registry,
		edit( location )
	);

	return {
		container,
		updateBlockAttributes,
		rerender: ( nextLocation ) => rerender( edit( nextLocation ) ),
	};
}

describe( 'location block in the editor', () => {
	// RichText gives and takes HTML, the name is stored as plain text.
	it.each( [
		[ 'Rock &amp; Roll', 'Rock & Roll' ],
		[ '&lt;b&gt;Home', '<b>Home' ],
		[ '<strong>Home</strong>', 'Home' ],
	] )( 'stores the name typed as %s in plain text', ( html, customName ) => {
		const { container, updateBlockAttributes, rerender } =
			renderEdit( PARIS );

		act( () => container.querySelector( 'button' ).click() );
		act( () => richText.props.onChange( html ) );

		const location = { ...PARIS, customName };
		expect( updateBlockAttributes ).toHaveBeenCalledWith( 'report', {
			location,
		} );

		rerender( location );
		const typed = document.createElement( 'div' );
		typed.innerHTML = richText.props.value;
		expect( typed.textContent ).toBe( customName );
	} );

	it.each( [ 'Rock & Roll', 'Rock &amp; Roll' ] )(
		'shows the stored name %s without its entities',
		( customName ) => {
			const { container } = renderEdit( { ...PARIS, customName } );
			const heading = container.querySelector( 'h2' );

			expect( heading.textContent ).toBe( 'Rock & Roll' );
			expect( heading.getAttribute( 'aria-label' ) ).toBe(
				'Rock & Roll'
			);
		}
	);

	it( 'keeps no markup of an unclosed tag', () => {
		const { container } = renderEdit( {
			...PARIS,
			customName: '<img src=x onerror=alert(1)',
		} );

		expect( container.querySelector( 'h2' ).textContent ).toBe( 'Paris' );
	} );
} );
