/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import {
	BlockControls,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { Dropdown, ToolbarButton } from '@wordpress/components';

/**
 * Internal dependencies
 */
import { PatternSelection, useReportPatterns } from './pattern-selection';

/**
 * Renders the pattern button of the report toolbar, as the Query Loop has
 * one: "Choose pattern" on the placeholder, "Change design" once the report
 * has its blocks, opening the patterns in a dropdown, where they keep the
 * location and settings of the report. Nothing while no pattern is
 * registered, nor on a locked report, which a pattern would replace.
 *
 * @param {Object}  props                Component props.
 * @param {string}  props.clientId       Report block clientId.
 * @param {Object}  props.attributes     Report block attributes.
 * @param {boolean} props.hasInnerBlocks Whether the report has its blocks.
 * @return {Element|null} Element to render.
 */
export default function PatternToolbar( {
	clientId,
	attributes,
	hasInnerBlocks,
} ) {
	const hasPatterns = useReportPatterns( clientId ).length > 0;
	const isLocked = useSelect(
		( select ) => {
			const { canEditBlock, canMoveBlock, canRemoveBlock } =
				select( blockEditorStore );
			return (
				! canEditBlock( clientId ) ||
				! canMoveBlock( clientId ) ||
				! canRemoveBlock( clientId )
			);
		},
		[ clientId ]
	);

	if ( ! hasPatterns || isLocked ) {
		return null;
	}

	return (
		<BlockControls group="other">
			<Dropdown
				contentClassName="block-editor-block-settings-menu__popover"
				focusOnMount="firstElement"
				expandOnMobile
				renderToggle={ ( { isOpen, onToggle } ) => (
					<ToolbarButton
						aria-haspopup="true"
						aria-expanded={ isOpen }
						onClick={ onToggle }
					>
						{ hasInnerBlocks
							? __( 'Change design', 'elio-blocks' )
							: __( 'Choose pattern', 'elio-blocks' ) }
					</ToolbarButton>
				) }
				renderContent={ () => (
					<PatternSelection
						clientId={ clientId }
						attributes={ attributes }
						showSearch={ false }
						showTitlesAsTooltip
					/>
				) }
			/>
		</BlockControls>
	);
}
