/**
 * Public website entry point. Each module enhances markup found by data attributes.
 */
import { initNavigation } from './site/navigation';
import { initBackToTop } from './site/back-to-top';
import { initCounters } from './site/counters';
import { initProductGallery } from './site/product-gallery';
import { initEnquiryDialog } from './site/enquiry-dialog';

initNavigation();
initBackToTop();
initCounters();
initProductGallery();
initEnquiryDialog();
