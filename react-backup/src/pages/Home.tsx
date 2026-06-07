import { Link } from 'react-router-dom';
import { ArrowRight, Star, ShoppingCart, ShieldCheck, Truck } from 'lucide-react';
import { mockProducts } from '../data/mock';

export default function Home() {
  const bestSellers = mockProducts.filter(p => p.isBestSeller).slice(0, 4);
  const newArrivals = mockProducts.filter(p => p.isNewArrival).slice(0, 4);

  return (
    <div className="w-full">
      {/* Hero Section */}
      <section className="relative h-[80vh] w-full overflow-hidden flex items-center bg-hero-bg">
        <div className="absolute inset-0 z-0 opacity-40 mix-blend-multiply">
          <img 
            src="https://images.unsplash.com/photo-1615397323214-72782b52479e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2400&q=80" 
            alt="Hero background" 
            className="w-full h-full object-cover object-center animate-float scale-105"
          />
          <div className="absolute inset-0 bg-hero-bg/50 backdrop-blur-[2px]"></div>
        </div>
        
        <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col items-center lg:items-start text-center lg:text-left">
          <span className="uppercase text-[10px] tracking-[0.3em] text-primary font-bold mb-4 animate-on-scroll">Spring Collection 2024</span>
          <h1 className="text-6xl md:text-7xl font-serif text-charcoal leading-[1.1] mb-6 max-w-2xl animate-on-scroll delay-100">
            Reveal Your <span className="italic font-light">Natural Inner</span> Radiance
          </h1>
          <p className="text-sm text-charcoal/80 mb-8 max-w-md leading-relaxed animate-on-scroll delay-200">
            Dermatologist-tested skincare designed for modern longevity. Shop our newest Botanical Elixir line.
          </p>
          <div className="flex space-x-4 animate-on-scroll delay-300">
            <Link to="/shop" className="btn-premium px-8 py-3.5 text-xs uppercase tracking-widest font-semibold flex items-center">
              Shop The Routine
            </Link>
            <Link to="/quiz" className="btn-premium px-8 py-3.5 text-xs uppercase tracking-widest font-semibold text-charcoal">
              Discovery Set
            </Link>
          </div>
        </div>
      </section>

      {/* Trust Badges */}
      <section className="bg-white py-8 border-b border-gray-100">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-wrap justify-center gap-8 md:gap-16">
            <div className="flex items-center space-x-3 text-gray-600">
              <ShieldCheck className="h-6 w-6 text-primary" />
              <span className="text-sm font-medium tracking-wide uppercase">100% Authentic Guaranteed</span>
            </div>
            <div className="flex items-center space-x-3 text-gray-600">
              <Truck className="h-6 w-6 text-primary" />
              <span className="text-sm font-medium tracking-wide uppercase">Free Shipping over $50</span>
            </div>
          </div>
        </div>
      </section>

      {/* Category Grid (Circular) */}
      <section className="py-20 bg-background">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-2xl font-serif mb-8 text-charcoal animate-on-scroll">Essentials by Category</h2>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            {['Cleansers', 'Serums', 'Toners', 'Sunscreens'].map((cat, i) => (
              <Link to={`/shop?category=${cat.toLowerCase()}`} key={i} className="group flex flex-col items-center cursor-pointer text-center animate-on-scroll" style={{ transitionDelay: `${i * 100}ms` }}>
                <div className="w-full max-w-[200px] aspect-square rounded-full border border-cream bg-white flex items-center justify-center overflow-hidden transition-transform duration-500 group-hover:scale-95 mb-4 relative">
                  <img 
                    src={i === 0 ? "https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" : i === 1 ? "https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" : i === 2 ? "https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" : "https://images.unsplash.com/photo-1556228578-0d85b1a4d571?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80"} 
                    alt={cat} 
                    className="w-full h-full object-cover"
                  />
                  <div className="absolute inset-0 bg-charcoal/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <span className="text-[11px] uppercase tracking-[0.2em] font-semibold text-charcoal">{cat}</span>
              </Link>
            ))}
          </div>
        </div>
      </section>

      {/* Product Grids */}
      <ProductGrid title="Best Sellers" products={bestSellers} />
      
      {/* Shop by Skin Type Banner block */}
      <section className="py-24 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-charcoal rounded-sm overflow-hidden flex flex-col md:flex-row shadow-xl">
            <div className="md:w-1/2 p-12 md:p-16 flex flex-col justify-center">
              <span className="text-secondary tracking-wider text-sm uppercase mb-3">Personalized Routine</span>
              <h2 className="text-3xl md:text-4xl font-serif text-white mb-6">Shop by Skin Type</h2>
              <p className="text-gray-400 mb-8">Not sure what your skin needs? Discover products formulated specifically for your unique skin concerns.</p>
              
              <div className="grid grid-cols-2 gap-4">
                {['Oily', 'Dry', 'Sensitive', 'Combination'].map((type) => (
                  <Link key={type} to={`/shop?skinType=${type.toLowerCase()}`} className="border border-gray-700 text-center py-4 text-white hover:border-secondary hover:bg-white/5 transition-all">
                    {type}
                  </Link>
                ))}
              </div>
            </div>
            <div className="md:w-1/2 h-64 md:h-auto break-words relative">
              <img 
                src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                alt="Skin types" 
                className="w-full h-full object-cover"
              />
            </div>
          </div>
        </div>
      </section>

      <ProductGrid title="New Arrivals" products={newArrivals} />
    </div>
  );
}

function ProductGrid({ title, products }: { title: string, products: any[] }) {
  return (
    <section className="py-16">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-end mb-8 animate-on-scroll">
          <div className="flex flex-col">
            <h2 className="text-2xl font-serif text-charcoal">{title}</h2>
            <div className="h-0.5 w-12 bg-secondary mt-1"></div>
          </div>
          <Link to="/shop" className="text-[10px] uppercase font-bold border-b border-charcoal pb-1 tracking-widest text-charcoal hover:text-secondary transition-colors">Explore All</Link>
        </div>
        
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {products.map((product, i) => (
            <div key={product.id} className="tilt-wrapper group flex flex-col text-sm animate-on-scroll" style={{ transitionDelay: `${Math.min(i*100, 400)}ms` }}>
              <Link to={`/product/${product.id}`} className="tilt-card block relative aspect-[4/5] mb-4 bg-white overflow-hidden shadow-sm border border-charcoal/5">
                <img 
                  src={product.image} 
                  alt={product.name} 
                  className="w-full h-full object-cover object-center transform group-hover:scale-105 transition-transform duration-700"
                />
                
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
      </div>
    </section>
  );
}
