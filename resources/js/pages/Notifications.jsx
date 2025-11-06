import React, { useState } from 'react'

export default function Notifications() {
  const [target, setTarget] = useState('1')
  const [message, setMessage] = useState('رسالة إشعار تجريبية')
  const [result, setResult] = useState('')
  const [loading, setLoading] = useState(false)

  async function send(e) {
    e.preventDefault()
    setLoading(true)
    setResult('')
    const token = localStorage.getItem('token') || ''
    try {
      const res = await fetch('/api/notifications/send', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` },
        body: JSON.stringify({ type: 'direct', target: [parseInt(target)], message })
      })
      const data = await res.json().catch(()=> ({}))
      setResult(JSON.stringify(data, null, 2))
    } catch (e) {
      setResult('خطأ في الإرسال')
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="max-w-2xl">
      <h2 className="text-lg font-semibold mb-4">إرسال إشعار</h2>
      <form onSubmit={send} className="space-y-3 bg-white p-4 rounded shadow">
        <div>
          <label className="block text-sm mb-1">معرف الهدف (Student Chat/ID)</label>
          <input className="border p-2 w-full rounded" value={target} onChange={(e)=>setTarget(e.target.value)} />
        </div>
        <div>
          <label className="block text-sm mb-1">نص الرسالة</label>
          <textarea className="border p-2 w-full rounded min-h-[120px]" value={message} onChange={(e)=>setMessage(e.target.value)} />
        </div>
        <button className="bg-green-600 text-white px-4 py-2 rounded disabled:opacity-60" disabled={loading}>
          {loading ? 'جاري الإرسال...' : 'إرسال'}
        </button>
      </form>

      {result && (
        <pre className="bg-gray-100 p-3 rounded mt-4 overflow-auto">{result}</pre>
      )}
    </div>
  )
}
