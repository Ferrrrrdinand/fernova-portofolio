export default function handler(req, res) {
  if (req.method !== 'POST') {
    return res.status(405).json({ ok: false, error: 'METHOD_NOT_ALLOWED: Use POST to send a transmission.' });
  }

  const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
  const name = String(body.senderName || '').trim();
  const email = String(body.senderEmail || '').trim();
  const mission = String(body.missionType || 'Freelance Quest').trim();
  const message = String(body.senderMsg || '').trim();

  if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !message) {
    return res.status(400).json({ ok: false, error: 'INVALID_PACKET: Ensure name, valid email, and message are provided.' });
  }

  const packetId = 'PKT-' + Math.random().toString(16).slice(2, 8).toUpperCase();
  return res.status(200).json({
    ok: true,
    packet_id: packetId,
    name,
    mission,
    timestamp: new Date().toISOString()
  });
}
