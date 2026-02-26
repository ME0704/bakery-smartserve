const ENV = {
    API_URL: process.env.MIX_HOST || import.meta.env.VITE_HOST || 'http://127.0.0.1:8000',
    API_KEY: process.env.MIX_API_KEY || import.meta.env.VITE_API_KEY || 'b6d68vy2-m7g5-20r0-5275-h103w73453q120',
    GOOGLE_MAP_KEY: process.env.MIX_GOOGLE_MAP_KEY || '',
    DEMO: false
};
export default ENV;