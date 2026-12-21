import { initCounters } from './counters';
import { initHeader } from './header';
import { initManifesto } from './manifesto';
import { initReadingThread } from './reading-thread';
import { initReveal } from './reveal';

document.documentElement.classList.add('js');

initHeader();
initReadingThread();
initReveal();
initManifesto();
initCounters();
