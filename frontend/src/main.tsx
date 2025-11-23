import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import { FpjsProvider } from '@fingerprintjs/fingerprintjs-pro-react'
import './index.css'
import App from './App.tsx'

const apiKey = import.meta.env.VITE_FINGERPRINT_PUBLIC_API_KEY || "sRs7u9fQsVDqGHVZMvvG"
const region = import.meta.env.VITE_FINGERPRINT_REGION || "eu"

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <FpjsProvider
      loadOptions={{
        apiKey: apiKey,
        region: region as "eu" | "us" | "ap"
      }}
    >
      <App />
    </FpjsProvider>
  </StrictMode>,
)
