import { initCounters } from './counters';
import { initHeader } from './header';
import { initManifesto } from './manifesto';
import { initReveal } from './reveal';

document.documentElement.classList.add('js');

initHeader();
initReveal();
initManifesto();
initCounters();
