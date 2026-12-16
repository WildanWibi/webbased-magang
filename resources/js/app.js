import { initDashboardCharts } from './charts';
import { initCustomSelects } from './select';
import {
    initDeleteModal,
    initDemoAutofill,
    initMobileNavToggle,
    initSubmitLoadingStates,
} from './ui';

document.addEventListener('DOMContentLoaded', () => {
    initMobileNavToggle();
    initCustomSelects();
    initDeleteModal();
    initDemoAutofill();
    initSubmitLoadingStates();
    initDashboardCharts();
});
