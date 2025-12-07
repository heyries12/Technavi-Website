import './bootstrap';
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

// Register Alpine.js persist plugin
Alpine.plugin(persist);

// Make Alpine available globally
window.Alpine = Alpine;

// Initialize Alpine.js
Alpine.start();