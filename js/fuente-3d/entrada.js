// Une Three.js y el modelo de la rueda en un solo archivo: js/visor3d.js
// Regenerar desde esta carpeta, después de editar caster3d.js:
// npx esbuild entrada.js --bundle --minify --format=iife --alias:three=./three/three.module.min.js --outfile=../visor3d.js
import * as T from 'three';
import {OrbitControls} from './three/OrbitControls.js';
import {caster,studio} from './caster3d.js';
window.EM3D={T,OrbitControls,caster,studio};
