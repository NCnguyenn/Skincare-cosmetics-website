import { useState } from 'react';
import { mockProducts } from '../data/mock';
import { Link } from 'react-router-dom';
import { Star, ShoppingCart, ChevronDown, ChevronUp, SlidersHorizontal } from 'lucide-react';

export default function Shop() {
  const [openFilters, setOpenFilters] = useState<{ [key: string]: boolean }>({ type: true, skin: true, price: false });

  const toggleFilter = (key: string) => {
    setOpenFilters(prev => ({ ...prev, [key]: !prev[key] }));
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div className="flex flex-col md:flex-row gap-10">
        
        {/* Left Sidebar Filter */}
        <aside className="w-full md:w-56 flex-shrink-0 pt-2">
          <div className="flex items-center justify-between mb-8 pb-4 border-b border-charcoal/10">
            <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal">Filter</h2>
            <SlidersHorizontal className="h-4 w-4 text-charcoal/50" />
          </div>

          <div className="space-y-6">
            {/* Category Filter */}
            <FilterSection title="Product Type" isOpen={openFilters.type} onToggle={() => toggleFilter('type')}>
              {['All', 'Cleansers', 'Serums', 'Moisturizers', 'Protectants', 'Masks'].map(item => (
                <label key={item} className="flex items-center space-x-3 mb-3 cursor-pointer group">
                  <input type="checkbox" className="form-checkbox text-primary border-gray-300 rounded-sm focus:ring-primary w-4 h-4 cursor-pointer" />
                  <span className="text-gray-600 group-hover:text-charcoal transition-colors text-sm">{item}</span>
                </label>
              ))}
            </FilterSection>

            {/* Skin Type Filter */}
            <FilterSection title="Skin Type" isOpen={openFilters.skin} onToggle={() => toggleFilter('skin')}>
              {['All Skin Types', 'Dry', 'Oily', 'Combination', 'Sensitive', 'Acne-Prone'].map(item => (
                <label key={item} className="flex items-center space-x-3 mb-3 cursor-pointer group">
                  <input type="checkbox" className="form-checkbox text-primary border-gray-300 rounded-sm focus:ring-primary w-4 h-4 cursor-pointer" />
                  <span className="text-gray-600 group-hover:text-charcoal transition-colors text-sm">{item}</span>
                </label>
              ))}
            </FilterSection>

            {/* Price Filter */}
            <FilterSection title="Price Range" isOpen={openFilters.price} onToggle={() => toggleFilter('price')}>
               <div className="pt-2">
                 <input type="range" className="w-full h-1 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary" />
                 <div className="flex justify-between text-xs text-gray-500 mt-3">
                   <span>$0</span>
                   <span>$150+</span>
                 </div>
               </div>
            </FilterSection>
          </div>
        </aside>

        {/* Main Product Area */}
        <div className="flex-1">
          {/* Top Control Bar */}
          <div className="flex flex-col sm:flex-row justify-between items-center mb-8 pb-4 border-b border-charcoal/10 bg-transparent">
            <div className="text-[11px] text-charcoal/60 mb-4 sm:mb-0 tracking-wider">
              SHOWING <span className="font-bold text-charcoal">{mockProducts.length}</span> PRODUCTS
            </div>
            
            <div className="flex items-center space-x-3">
              <label htmlFor="sort" className="text-[10px] uppercase font-bold tracking-widest text-charcoal">Sort By:</label>
              <select id="sort" className="bg-transparent border-0 border-b border-charcoal/30 text-[11px] text-charcoal py-1 pl-1 pr-6 focus:ring-0 focus:border-charcoal outline-none cursor-pointer">
                <option>Best Sellers</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>New Arrivals</option>
              </select>
            </div>
          </div>

          {/* Product Grid */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {mockProducts.map((product, index) => (
              <div key={product.id} className="tilt-wrapper group flex flex-col text-sm animate-on-scroll" style={{ transitionDelay: `${(index % 3) * 100}ms` }}>
                <Link to={`/product/${product.id}`} className="tilt-card block relative aspect-[4/5] mb-4 bg-white overflow-hidden shadow-sm border border-charcoal/5">
                  <img src={product.image} alt={product.name} className="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700" />
                  
                  {/* Hover Add to Cart Button */}
                  <div className="absolute w-full bottom-0 left-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out z-20">
                    <button onClick={(e) => { e.preventDefault(); alert('Added to cart!'); }} className="btn-premium w-full flex items-center justify-center gap-2 py-3">
                      Add to Cart
                    </button>
                  </div>
                </Link>
                
                <div className="flex flex-col flex-grow text-center">
                  <p className="text-[9px] text-charcoal/50 mb-1 uppercase tracking-widest font-bold">{product.category}</p>
                  <Link to={`/product/${product.id}`} className="font-serif text-charcoal mb-1 leading-snug">
                    {product.name}
                  </Link>
                  <span className="font-medium text-charcoal text-xs mt-1">${product.price.toFixed(2)}</span>
                </div>
              </div>
            ))}
          </div>

          {/* Pagination */}
          <div className="mt-16 flex justify-center border-t border-gray-200 pt-8">
            <nav className="flex items-center space-x-2">
              <button className="px-3 py-1 border border-gray-300 text-gray-500 hover:text-charcoal hover:border-gray-500 transition-colors bg-white rounded-sm">Previous</button>
              <button className="w-8 h-8 flex items-center justify-center bg-primary text-white font-medium rounded-sm">1</button>
              <button className="w-8 h-8 flex items-center justify-center hover:bg-gray-100 text-gray-600 rounded-sm transition-colors">2</button>
              <button className="w-8 h-8 flex items-center justify-center hover:bg-gray-100 text-gray-600 rounded-sm transition-colors">3</button>
              <button className="px-3 py-1 border border-gray-300 text-gray-500 hover:text-charcoal hover:border-gray-500 transition-colors bg-white rounded-sm">Next</button>
            </nav>
          </div>

        </div>
      </div>
    </div>
  );
}

function FilterSection({ title, isOpen, onToggle, children }: { title: string, isOpen: boolean, onToggle: () => void, children: React.ReactNode }) {
  return (
    <div className="border-b border-charcoal/10 pb-5">
      <button 
        className="flex w-full justify-between items-center text-[10px] uppercase font-bold tracking-widest text-charcoal py-2 group focus:outline-none"
        onClick={onToggle}
      >
        <span>{title}</span>
        {isOpen ? <ChevronUp className="w-3 h-3 text-charcoal/40 group-hover:text-charcoal transition-colors" /> : <ChevronDown className="w-3 h-3 text-charcoal/40 group-hover:text-charcoal transition-colors" />}
      </button>
      <div className={`mt-3 overflow-hidden transition-all duration-300 ease-in-out ${isOpen ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'}`}>
        {children}
      </div>
    </div>
  );
}
