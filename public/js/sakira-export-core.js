// Berkas PDF dan ZIP lokal untuk ekspor halaman SaKiRa.
const enc=new TextEncoder();
const bytes=s=>enc.encode(s);
const join=parts=>{const out=new Uint8Array(parts.reduce((n,p)=>n+p.length,0));let at=0;for(const p of parts){out.set(p,at);at+=p.length;}return out;};
export function makePdf(jpegs,width=1680,height=1188) {
  if(!jpegs.length)throw new Error('Pilih minimal satu halaman.');

  const n=2+jpegs.length*3,objects=[];
  objects[1]=bytes('<< /Type /Catalog /Pages 2 0 R >>');
  objects[2]=bytes('<< /Type /Pages /Count '+jpegs.length+' /Kids ['+jpegs.map((_,i)=>(3+i*3)+' 0 R').join(' ')+'] >>');
  jpegs.forEach((entry,i)=>{
    const jpeg=entry.data||entry;
    const imageWidth=entry.width||width,imageHeight=entry.height||height;
    const paperWidth=imageWidth*72/600,paperHeight=imageHeight*72/600;
    const p=3+i*3,im=p+1,co=p+2;
    objects[p]=bytes('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '+paperWidth+' '+paperHeight+'] /Resources << /XObject << /I'+i+' '+im+' 0 R >> >> /Contents '+co+' 0 R >>');
    objects[im]=join([bytes('<< /Type /XObject /Subtype /Image /Width '+imageWidth+' /Height '+imageHeight+' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '+jpeg.length+' >>\nstream\n'),jpeg,bytes('\nendstream')]);
    const content='q\n'+paperWidth+' 0 0 '+paperHeight+' 0 0 cm\n/I'+i+' Do\nQ\n';
    objects[co]=bytes('<< /Length '+bytes(content).length+' >>\nstream\n'+content+'endstream');
  });
  const parts=[bytes('%PDF-1.4\n%SaKiRa\n')],offsets=[0];let offset=parts[0].length;
  for(let i=1;i<=n;i++) {offsets.push(offset);const part=join([bytes(i+' 0 obj\n'),objects[i],bytes('\nendobj\n')]);parts.push(part);offset+=part.length;}
  const xref=offset;
  parts.push(bytes('xref\n0 '+(n+1)+'\n0000000000 65535 f \n'+offsets.slice(1).map(o=>String(o).padStart(10,'0')+' 00000 n \n').join('')+'trailer\n<< /Size '+(n+1)+' /Root 1 0 R >>\nstartxref\n'+xref+'\n%%EOF\n'));
  return join(parts);
}
let crcTable;
function crc32(data) {
  crcTable ||= Array.from({length:256},(_,i)=>{for(let k=0;k<8;k++)i=i&1?0xedb88320^(i>>>1):i>>>1;return i>>>0;});
  let crc=0xffffffff;for(const b of data)crc=crcTable[(crc^b)&255]^(crc>>>8);return(crc^0xffffffff)>>>0;
}
export function makeZip(files) {
  if(!files.length)throw new Error('Tidak ada gambar yang dipilih.');
  const local=[],central=[];let offset=0;
  for(const file of files) {
    const name=bytes(file.name),data=file.data,crc=crc32(data),h=new Uint8Array(30),v=new DataView(h.buffer);
    v.setUint32(0,0x04034b50,true);v.setUint16(4,20,true);v.setUint16(6,0x800,true);v.setUint16(12,0x21,true);v.setUint32(14,crc,true);v.setUint32(18,data.length,true);v.setUint32(22,data.length,true);v.setUint16(26,name.length,true);
    local.push(h,name,data);const c=new Uint8Array(46),cv=new DataView(c.buffer);
    cv.setUint32(0,0x02014b50,true);cv.setUint16(4,20,true);cv.setUint16(6,20,true);cv.setUint16(8,0x800,true);cv.setUint16(14,0x21,true);cv.setUint32(16,crc,true);cv.setUint32(20,data.length,true);cv.setUint32(24,data.length,true);cv.setUint16(28,name.length,true);cv.setUint32(42,offset,true);
    central.push(c,name);offset+=h.length+name.length+data.length;
  }
  const directory=join(central),end=new Uint8Array(22),v=new DataView(end.buffer);
  v.setUint32(0,0x06054b50,true);v.setUint16(8,files.length,true);v.setUint16(10,files.length,true);v.setUint32(12,directory.length,true);v.setUint32(16,offset,true);
  return join([...local,directory,end]);
}
export function dataUrlBytes(url) {const s=atob(url.split(',')[1]);return Uint8Array.from(s,c=>c.charCodeAt(0));}
