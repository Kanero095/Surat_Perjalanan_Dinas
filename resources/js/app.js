import Alpine from 'alpinejs';
import spmForm from './spm-form';
import { initLoadingManager } from './loading';

Alpine.data('spmForm', spmForm);

window.Alpine = Alpine;

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLoadingManager);
} else {
    initLoadingManager();
}
