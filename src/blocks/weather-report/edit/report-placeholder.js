/**
 * WordPress dependencies
 */
import { useSelect, useDispatch } from '@wordpress/data';
import {
	createBlocksFromInnerBlocksTemplate,
	store as blocksStore,
} from '@wordpress/blocks';
import { useState } from '@wordpress/element';
import {
	store as blockEditorStore,
	__experimentalBlockVariationPicker,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, Placeholder } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { useResizeObserver } from '@wordpress/compose';

/**
 * Internal dependencies
 */
import { useReportBlockVariations, REPORT_BLOCK_NAME } from '../utils';
import sunCloud from '../../../icons/components/sun-cloud';
import PatternSelectionModal, { useReportPatterns } from './pattern-selection';
import PatternToolbar from './pattern-toolbar';

/**
 * Renders the variation picker for "Start blank" (same pattern as Query's QueryVariationPicker).
 *
 * @param {Object}                      props          Component props.
 * @param {Object}                      props.icon     Block icon.
 * @param {string}                      props.label    Block title.
 * @param {(variation: Object) => void} props.onSelect Applies the picked variation.
 * @return {Element} Element to render.
 */
function ReportVariationPicker( { icon, label, onSelect } ) {
	const variations = useReportBlockVariations();
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			<__experimentalBlockVariationPicker
				icon={ icon }
				label={ label }
				variations={ variations }
				onSelect={ onSelect }
			/>
		</div>
	);
}

/**
 * Renders the Report block placeholder when it has no inner blocks, as Query's
 * QueryPlaceholder: "Choose" opens the patterns, "Start blank" the variation
 * picker; "Choose pattern" in the toolbar the patterns too. The report asks
 * for its location once it has its blocks (see edit.js).
 *
 * @param {Object}                       props               Component props.
 * @param {string}                       props.clientId      Report block clientId.
 * @param {Object}                       props.attributes    Report block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attributes setter.
 * @param {boolean}                      props.isSelected    Whether the block is selected.
 * @param {string}                       props.name          Block name.
 * @return {Element} Element to render.
 */
export default function ReportPlaceholder( {
	clientId,
	attributes,
	setAttributes,
	isSelected,
	name = REPORT_BLOCK_NAME,
} ) {
	const [ isStartingBlank, setIsStartingBlank ] = useState( false );
	const [ isPatternModalOpen, setIsPatternModalOpen ] = useState( false );
	const hasPatterns = useReportPatterns( clientId ).length > 0;
	const [ containerWidth, setContainerWidth ] = useState( 0 );

	const resizeObserverRef = useResizeObserver( ( [ entry ] ) => {
		setContainerWidth( entry?.contentRect?.width ?? 0 );
	} );

	const SMALL_CONTAINER_BREAKPOINT = 160;
	const isSmallContainer =
		containerWidth > 0 && containerWidth < SMALL_CONTAINER_BREAKPOINT;

	const { blockType, activeBlockVariation } = useSelect(
		( select ) => {
			const { getActiveBlockVariation, getBlockType } =
				select( blocksStore );
			return {
				blockType: getBlockType( name ),
				activeBlockVariation: getActiveBlockVariation(
					name,
					attributes
				),
			};
		},
		[ name, attributes ]
	);

	const { replaceInnerBlocks } = useDispatch( blockEditorStore );

	const icon =
		activeBlockVariation?.icon?.src ||
		activeBlockVariation?.icon ||
		blockType?.icon?.src ||
		sunCloud;
	const label = activeBlockVariation?.title || blockType?.title;
	const blockProps = useBlockProps( { ref: resizeObserverRef } );

	// The attributes of a variation are part of its layout, as its icon shows:
	// Minimal puts the icon and the temperature in a centered row.
	const applyVariation = ( variation ) => {
		if ( variation?.attributes ) {
			setAttributes( variation.attributes );
		}
		if ( variation?.innerBlocks?.length ) {
			replaceInnerBlocks(
				clientId,
				createBlocksFromInnerBlocksTemplate( variation.innerBlocks ),
				false
			);
		}
	};

	if ( isStartingBlank ) {
		return (
			<ReportVariationPicker
				icon={ icon }
				label={ label }
				onSelect={ applyVariation }
			/>
		);
	}

	return (
		<div { ...blockProps }>
			{ isSelected && (
				<PatternToolbar
					clientId={ clientId }
					attributes={ attributes }
					hasInnerBlocks={ false }
				/>
			) }
			<Placeholder
				className="wp-block-elio-report-placeholder block-editor-media-placeholder"
				icon={ ! isSmallContainer && icon }
				label={ ! isSmallContainer && label }
				instructions={
					! isSmallContainer &&
					( hasPatterns
						? __(
								'Choose a pattern for the weather report or start blank.',
								'elio-blocks'
							)
						: __(
								'Start blank and pick a layout.',
								'elio-blocks'
							) )
				}
				withIllustration={ isSmallContainer }
			>
				{ ! isSmallContainer && (
					<>
						{ hasPatterns && (
							<Button
								variant="primary"
								onClick={ () => setIsPatternModalOpen( true ) }
								__next40pxDefaultSize
							>
								{ __( 'Choose', 'elio-blocks' ) }
							</Button>
						) }
						<Button
							variant="secondary"
							onClick={ () => setIsStartingBlank( true ) }
							__next40pxDefaultSize
						>
							{ __( 'Start blank', 'elio-blocks' ) }
						</Button>
					</>
				) }
			</Placeholder>
			{ isPatternModalOpen && (
				<PatternSelectionModal
					clientId={ clientId }
					attributes={ attributes }
					onRequestClose={ () => setIsPatternModalOpen( false ) }
				/>
			) }
		</div>
	);
}
