export default function handler(req, res) {
  const orderId = String(req.query?.order_id || 'FN-DEMO').trim();
  const productId = String(req.query?.product_id || 'FN-TPL-01').trim();
  const filename = `${productId.toLowerCase()}-package.txt`;

  res.setHeader('Content-Type', 'text/plain; charset=utf-8');
  res.setHeader('Content-Disposition', `attachment; filename="${filename}"`);

  return res.status(200).send(
    [
      '============================================================',
      'FERNOVA DIGITAL STORE - OFFICIAL PACKAGE LICENSE',
      '============================================================',
      `Order ID    : ${orderId}`,
      `Product ID  : ${productId}`,
      `License Key : FN-LIC-${Buffer.from(orderId + productId).toString('hex').slice(0, 12).toUpperCase()}`,
      `Issued At   : ${new Date().toISOString()}`,
      '============================================================',
      '',
      'Thank you for supporting FERNOVA (Ideas * Craft * Evolve)!'
    ].join('\n')
  );
}
