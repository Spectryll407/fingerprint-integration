import { useState, useEffect } from 'react'
import { useVisitorData } from '@fingerprintjs/fingerprintjs-pro-react'
import axios from 'axios'
import './App.css'

interface BackendResponse {
  success: boolean
  data?: {
    ip_address?: string
    city?: string
    country?: string
    visitor_id?: string
    request_id?: string
    timestamp?: number
    raw_data?: any
  }
  message?: string
  errors?: any
}

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

function App() {
  const { isLoading, error, data, getData } = useVisitorData(
    { extendedResult: true },
    { immediate: true }
  )
  
  const [backendData, setBackendData] = useState<BackendResponse | null>(null)
  const [backendLoading, setBackendLoading] = useState(false)
  const [backendError, setBackendError] = useState<string | null>(null)

  const fetchBackendData = async (requestId: string) => {
    if (!requestId) return
    
    setBackendLoading(true)
    setBackendError(null)
    
    try {
      const response = await axios.post<BackendResponse>(
        `${API_URL}/fingerprint/event`,
        { fpRequestId: requestId }
      )
      setBackendData(response.data)
    } catch (err: any) {
      console.error('Backend API error:', err)
      setBackendError(err.response?.data?.message || err.message || 'Failed to fetch data from backend')
      setBackendData(null)
    } finally {
      setBackendLoading(false)
    }
  }

  // Automatically call backend when visitor data is loaded
  useEffect(() => {
    if (data?.requestId && !backendLoading && !backendData) {
      fetchBackendData(data.requestId)
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [data?.requestId])

  const handleReload = async () => {
    const visitorData = await getData({ ignoreCache: true })
    if (visitorData?.requestId) {
      fetchBackendData(visitorData.requestId)
    }
  }

  return (
    <div className="app-container">
      <h1>Fingerprint Pro Application</h1>
      
      <div className="section">
        <h2>Visitor Identification</h2>
        <div className="card">
          <p><strong>Visitor ID:</strong> {isLoading ? 'Loading...' : data?.visitorId || 'N/A'}</p>
          <p><strong>Request ID:</strong> {isLoading ? 'Loading...' : data?.requestId || 'N/A'}</p>
          
          {error && (
            <div className="error">
              <p><strong>Error:</strong> {error.message}</p>
            </div>
          )}
          
          <button onClick={handleReload} disabled={isLoading || backendLoading}>
            {isLoading || backendLoading ? 'Loading...' : 'Reload Data'}
          </button>
        </div>
      </div>

      <div className="section">
        <h2>Backend Data</h2>
        <div className="card">
          {backendLoading && (
            <p>Fetching data from backend...</p>
          )}
          
          {backendError && (
            <div className="error">
              <p><strong>Backend Error:</strong> {backendError}</p>
            </div>
          )}
          
          {backendData?.success && backendData.data && (
            <div className="backend-data">
              <h3>Location Information</h3>
              <p><strong>IP Address:</strong> {backendData.data.ip_address || 'N/A'}</p>
              <p><strong>City:</strong> {backendData.data.city || 'N/A'}</p>
              <p><strong>Country:</strong> {backendData.data.country || 'N/A'}</p>
              <p><strong>Visitor ID:</strong> {backendData.data.visitor_id || 'N/A'}</p>
              <p><strong>Request ID:</strong> {backendData.data.request_id || 'N/A'}</p>
              
              {backendData.data.timestamp && (
                <p><strong>Timestamp:</strong> {new Date(backendData.data.timestamp).toLocaleString()}</p>
              )}
              
              <details>
                <summary>Full Raw Data</summary>
                <pre>{JSON.stringify(backendData.data.raw_data, null, 2)}</pre>
              </details>
            </div>
          )}
          
          {backendData?.success === false && (
            <div className="error">
              <p><strong>Error:</strong> {backendData.message || 'Unknown error'}</p>
              {backendData.errors && (
                <pre>{JSON.stringify(backendData.errors, null, 2)}</pre>
              )}
            </div>
          )}
        </div>
      </div>

      <div className="section">
        <h2>Raw Fingerprint Data</h2>
        <div className="card">
          <details>
            <summary>View Full Visitor Data</summary>
            <pre>{error ? error.message : JSON.stringify(data, null, 2)}</pre>
          </details>
        </div>
      </div>
    </div>
  )
}

export default App
