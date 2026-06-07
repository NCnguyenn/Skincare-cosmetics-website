import { useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { mockProducts } from '../data/mock';
import { Star, Heart, Minus, Plus, ShoppingBag } from 'lucide-react';

export default function ProductDetail() {
  const { id } = useParams();
  const product = mockProducts.find(p => p.id === id) || mockProducts[0];
  const [quantity, setQuantity] = useState(1);
  const [activeTab, setActiveTab] = useState('description');
  
  // Dummy cross-sell products
  const crossSellItems = mockProducts.filter(p => p.id !== product.id).slice(0, 4);

  return (
    <div className="w-full">
      {/* Breadcrumb */}
      <div className="bg-transparent border-b border-charcoal/10">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-[10px] uppercase font-bold tracking-widest text-charcoal/50">
          <Link to="/" className="hover:text-charcoal transition-colors">Home</Link>
          <span className="mx-2 text-charcoal/30">/</span>
          <Link to="/shop" className="hover:text-charcoal transition-colors">Shop</Link>
          <span className="mx-2 text-charcoal/30">/</span>
          <span className="text-charcoal">{product.name}</span>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
        <div className="flex flex-col lg:flex-row gap-12 lg:gap-24 mb-20">
          
          {/* Left: Product Media Gallery */}
          <div className="flex-1">
            <div className="aspect-[4/5] lg:aspect-square bg-white shadow-sm overflow-hidden mb-4 relative">
              <img src={product.image} alt={product.name} className="w-full h-full object-cover" />
            </div>
            {/* Thumbnails (mockly reusing the same image) */}
            <div className="flex gap-4 overflow-x-auto pb-2">
              {[1, 2, 3].map((_, i) => (
                <button key={i} className={`w-20 h-20 flex-shrink-0 border-2 ${i === 0 ? 'border-primary' : 'border-transparent opacity-60'} overflow-hidden hover:opacity-100 transition-all`}>
                  <img src={product.image} alt="Thumbnail" className="w-full h-full object-cover" />
                </button>
              ))}
            </div>
          </div>

          {/* Right: Product Info */}
          <div className="flex-1 flex flex-col pt-4">
            <div className="text-[10px] uppercase font-bold tracking-widest text-charcoal/60 mb-2">{product.brand}</div>
            <h1 className="text-4xl font-serif text-charcoal mb-4 leading-tight">{product.name}</h1>
            
            <div className="flex items-center space-x-4 mb-6">
              <div className="flex text-charcoal">
                {[...Array(5)].map((_, i) => (
                  <Star key={i} className={`w-3.5 h-3.5 ${i < Math.floor(product.rating) ? 'fill-current' : 'text-charcoal/20'}`} />
                ))}
              </div>
              <span className="text-[10px] uppercase tracking-widest text-charcoal/60 font-bold">{product.rating} ({product.reviews} reviews)</span>
            </div>

            <div className="text-2xl font-serif text-charcoal mb-8">${product.price.toFixed(2)}</div>
            
            <p className="text-charcoal/70 mb-10 leading-relaxed text-[13px] max-w-lg">
              {product.description}
            </p>

            <div className="h-px w-full bg-charcoal/10 mb-10"></div>

            {/* Quantity Selector & CTAs */}
            <div className="flex flex-col sm:flex-row gap-4 mb-8">
              <div className="flex items-center border border-charcoal/20 bg-transparent w-32 shrink-0">
                <button onClick={() => setQuantity(Math.max(1, quantity - 1))} className="px-4 py-3 text-charcoal/60 hover:text-charcoal transition-colors">
                  <Minus className="w-3.5 h-3.5" />
                </button>
                <div className="flex-1 text-center text-xs font-bold">{quantity}</div>
                <button onClick={() => setQuantity(quantity + 1)} className="px-4 py-3 text-charcoal/60 hover:text-charcoal transition-colors">
                  <Plus className="w-3.5 h-3.5" />
                </button>
              </div>

              <button className="flex-1 bg-charcoal text-white font-bold hover:bg-black transition-colors px-6 py-3 flex items-center justify-center gap-3 shadow-md text-[10px] uppercase tracking-[0.2em]">
                <ShoppingBag className="w-4 h-4" />
                Add to Cart — ${(product.price * quantity).toFixed(2)}
              </button>

              <button className="border border-charcoal/20 text-charcoal hover:text-secondary hover:border-secondary transition-colors px-4 py-3 flex items-center justify-center bg-transparent shrink-0">
                <Heart className="w-4 h-4" />
              </button>
            </div>
            
            <div className="text-[10px] uppercase tracking-widest text-charcoal/60 space-y-3 mb-10">
              <p><span className="font-bold text-charcoal">Formulated for:</span> {product.skinType}</p>
              <p><span className="font-bold text-charcoal">Shipping:</span> Free delivery over $50</p>
            </div>

            {/* Accordion/Tabs Block */}
            <div className="border-t border-b border-charcoal/10">
               <div className="flex border-b border-charcoal/10">
                 {['description', 'ingredients', 'how to use'].map(tab => (
                   <button 
                     key={tab}
                     onClick={() => setActiveTab(tab)}
                     className={`flex-1 py-4 text-center text-[10px] font-bold tracking-[0.2em] uppercase transition-colors ${activeTab === tab ? 'text-charcoal border-b-2 border-charcoal' : 'text-charcoal/40 hover:text-charcoal'}`}
                   >
                     {tab}
                   </button>
                 ))}
               </div>
               <div className="py-6 text-[13px] text-charcoal/70 leading-relaxed min-h-[150px]">
                 {activeTab === 'description' && <p>{product.description} Plus, it is vegan, cruelty-free, and packaged sustainably ensuring you get the most authentic luxury experience.</p>}
                 {activeTab === 'ingredients' && <p>Aqua (Water), Glycerin, Butylene Glycol, Caprylic/Capric Triglyceride, Sodium Hyaluronate, Niacinamide, Centella Asiatica Extract, Tocopherol.</p>}
                 {activeTab === 'how to use' && <p>Apply 2-3 drops to clean, dry skin morning and evening. Gently press into face and neck until fully absorbed. Follow with moisturizer.</p>}
               </div>
            </div>

          </div>
        </div>
      </div>

      {/* Cross-selling Block */}
      <section className="bg-background border-t border-charcoal/10 py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-2xl font-serif text-charcoal mb-10 text-center">You May Also Like</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
             {crossSellItems.map(item => (
                <div key={item.id} className="group flex flex-col text-center text-sm">
                  <Link to={`/product/${item.id}`} className="block relative aspect-[4/5] mb-4 overflow-hidden border border-charcoal/5 bg-white">
                    <img src={item.image} alt={item.name} className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                  </Link>
                  <p className="text-[9px] text-charcoal/50 mb-1 uppercase tracking-widest font-bold">{item.category}</p>
                  <Link to={`/product/${item.id}`} className="font-serif text-charcoal hover:text-secondary mb-1 leading-snug">{item.name}</Link>
                  <span className="font-medium text-charcoal text-xs">${item.price.toFixed(2)}</span>
                </div>
             ))}
          </div>
        </div>
      </section>
    </div>
  );
}
