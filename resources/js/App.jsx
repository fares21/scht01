import React from 'react'
import { Outlet, useNavigate } from 'react-router-dom'
import Nav from './components/Nav'

export default function App() {
  const navigate = useNavigate()
  React.useEffect(() => {
    const token = localStorage.getItem('token')
    if (!token) navigate('/')
  }, [navigate])

  return (
    <div className="min-h-screen">
      <Nav />
      <main className="max-w-6xl mx-auto p-4">
        <Outlet />
      </main>
    </div>
  )
}
