import React, { useState } from 'react'

export default function Login() {
  const [email, setEmail] = useState('admin@school.tld')
  const [password, setPassword] = useState('password')
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)

  async function submit(e) {
    e.preventDefault()
    setError('')
    setLoading(true)
    try {
      const res = await fetch('/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
      })
      if (!res.ok) {
        const msg = await res.json().catch(() => ({}))
        setError(msg?.message || 'بيانات اعتماد غير صحيحة')
        setLoading(false)
        return
      }
      const data = await res.json()
      localStorage.setItem('token', data.token)
      location.href = '/panel'
    } catch (err) {
      setError('خطأ في الاتصال')
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50">
      <form onSubmit={submit} className="bg-white p-8 rounded shadow w-full max-w-md">
        <h1 className="text-xl font-semibold mb-4 text-center">تسجيل الدخول</h1>
        <label className="block text-sm mb-1">البريد الإلكتروني</label>
        <input
          className="border p-2 w-full rounded"
          placeholder="email@example.com"
          value={email}
          onChange={(e)=>setEmail(e.target.value)}
        />
        <label className="block text-sm mt-3 mb-1">كلمة المرور</label>
        <input
          className="border p-2 w-full rounded"
          type="password"
          placeholder="••••••••"
          value={password}
          onChange={(e)=>setPassword(e.target.value)}
        />
        {error && <div className="text-red-600 mt-3">{error}</div>}
        <button
          className="bg-blue-600 text-white px-4 py-2 rounded mt-4 w-full disabled:opacity-60"
          disabled={loading}
        >
          {loading ? 'جاري الدخول...' : 'دخول'}
        </button>
      </form>
    </div>
  )
}
