import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderFileTypeSelectorItem,
    renderFileTypeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class FileTypeFilter extends BaseFilter {
    constructor() {
        super(
            '#file-type-selectors',
            renderFileTypeSelectorItem,
            renderFileTypeSelectorChoice,
            'fileTypeFilterChanged'
        );
    }
}
