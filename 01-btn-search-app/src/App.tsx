import { useState, useEffect } from 'react';

const products = [
  { name: "Laptop", price: 1200000 },
  { name: "Smartphone", price: 800000 },
  { name: "Tablet", price: 600000 },
];

function App() {
  const [searchTerm, setSearchTerm] = useState("");
  const [filteredProducts, setFilteredProducts] = useState(products);
  // State tambahan untuk nilai yang sudah di-debounce
  const [debouncedTerm, setDebouncedTerm] = useState("");

  // 1. Logic Debounce: Menunda pengupdatean debouncedTerm
  useEffect(() => {
    const handler = setTimeout(() => {
      setDebouncedTerm(searchTerm);
    }, 500); // Tunggu 500ms setelah user berhenti mengetik

    // Cleanup function: Menghapus timer jika user mengetik lagi sebelum 500ms
    return () => {
      clearTimeout(handler);
    };
  }, [searchTerm]);

  // 2. Logic Filter: Hanya berjalan ketika debouncedTerm berubah
  useEffect(() => {
    const results = products.filter((product) =>
      product.name.toLowerCase().includes(debouncedTerm.toLowerCase())
    );
    setFilteredProducts(results);
  }, [debouncedTerm]);

  return (
    <div className="container">
      <h1 className="title">Daftar Produk</h1>
      
      <input
        type="text"
        className="search-input"
        placeholder="Cari nama produk..."
        value={searchTerm}
        onChange={(e) => setSearchTerm(e.target.value)}
      />

      {filteredProducts.length > 0 ? (
        <table className="product-table">
          <thead>
            <tr>
              <th>Nama Produk</th>
              <th style={{ textAlign: 'right' }}>Harga</th>
            </tr>
          </thead>
          <tbody>
            {filteredProducts.map((product, index) => (
              <tr key={index}>
                <td className="product-name">{product.name}</td>
                <td className="price-column">
                  {product.price.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' })}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      ) : (
        <div className="empty-state">Produk tidak ditemukan.</div>
      )}
    </div>
  );
}

export default App;
