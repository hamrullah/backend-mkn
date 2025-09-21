const puppeteer = require('puppeteer');
const fs = require('fs');

(async () => {
    const browser = await puppeteer.launch({ headless: true });
    const page = await browser.newPage();
    await page.goto('http://localhost/test/bansos-jpl/printPdf/bulkPdfBody?provinsi=jawa tengah&kabupaten=KAB. BANJARNEGARA&kecamatan=BANJARMANGU&type_send=2', {waitUntil: 'networkidle2'});
    const pdfBuffer = await page.pdf({ format: 'A4' });
    await browser.close();
    fs.writeFile('hasil.pdf', pdfBuffer, (err) => {
        if (err) {
            console.error(err);
        } else {
            console.log('PDF berhasil di-generate');
        }
    });
})();
