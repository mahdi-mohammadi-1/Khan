import {defineConfig} from 'vite';
import react from '@vitejs/plugin-react';
const buildId=String(Date.now());
const versionPlugin={name:'dashboard-version',generateBundle(){this.emitFile({type:'asset',fileName:'version.json',source:JSON.stringify({build:buildId})})}};
export default defineConfig({plugins:[react(),versionPlugin],define:{__BUILD_ID__:JSON.stringify(buildId)},server:{host:'0.0.0.0',allowedHosts:true},preview:{host:'0.0.0.0',allowedHosts:true}});
