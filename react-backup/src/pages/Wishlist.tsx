import { Link } from 'react-router-dom';
import { mockProducts } from '../data/mock';
import { ShoppingCart, Heart, Search } from 'lucide-react';
import { useState } from 'react';

export default function Wishlist() {
  const [wishlistItems, setWishlistItems] = useState([mockProducts[3], mockProducts[5], mockProducts[2]]);

  const removeFromWishlist = (id: string) => {
    setWishlistItems(wishlistItems.filter(item => item.id !== id));
  };

  if (wishlistItems.length === 0) {
    return (
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center min-h-[60vh] flex flex-col items-center justify-center">
        <div className="w-24 h-24 mb-6 border border-charcoal/30 flex items-center justify-center mx-auto text-charcoal/40 bg-charcoal/5">
          <Heart className="w-10 h-10" />
        </div>
        <h1 className="font-serif text-3xl text-charcoal mb-4">Your wishlist is empty</h1>
        <p className="text-[11px] uppercase font-bold tracking-widest text-charcoal/60 mb-8 max-w-md mx-auto leading-relaxed">Found something you like? Add items to your wishlist to keep track of them for later.</p>
        <Link to="/shop" className="bg-charcoal text-white px-8 py-4 text-[10px] uppercase font-bold tracking-widest hover:bg-black transition-colors inline-block shadow-md">
          Discover Products
        </Link>
      </div>
    );
  }

  return (
    <div className="bg-background min-h-[80vh]">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 lg:pt-16">
        <div className="flex justify-between items-end mb-12 border-b border-charcoal/10 pb-4">
           <h1 className="font-serif text-4xl text-charcoal leading-tight">My Wishlist <span className="text-secondary font-serif">({wishlistItems.length})</span></h1>
          <div className="relative hidden sm:block">
            <Search className="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-charcoal/40" />
            <input type="text" placeholder="Search wishlist..." className="pl-10 pr-4 py-2 border-b border-charcoal/20 text-[13px] focus:outline-none focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/40 w-64 transition-colors" />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          {wishlistItems.map(product => (
            <div key={product.id} className="group flex flex-col">
              <div className="block relative aspect-[4/5] mb-5 bg-[#FAF9F6] border border-charcoal/5 overflow-hidden">
                <Link to={`/product/${product.id}`}>
                  <img src={product.image} alt={product.name} className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                </Link>
                
                {/* Remove from wishlist button */}
                <button 
                  onClick={() => removeFromWishlist(product.id)}
                  className="absolute top-3 right-3 w-8 h-8 bg-background/80 backdrop-blur-sm shadow border border-charcoal/10 flex items-center justify-center text-[#E8B4B8] hover:text-[#D4A0A4] transition-colors z-10"
                >
                  <Heart className="w-4 h-4 fill-current" />
                </button>
                
                {/* Add to Cart Hover */}
                <div className="absolute w-full bottom-0 left-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-10">
                  <button onClick={() => alert('Moved to cart!')} className="w-full bg-charcoal/90 backdrop-blur text-white py-3 text-[10px] uppercase tracking-widest font-bold flex items-center justify-center gap-2 hover:bg-charcoal shadow-lg border border-white/10">
                    <ShoppingCart className="w-3.5 h-3.5" /> Move to Cart
                  </button>
                </div>
              </div>
              
              <div className="flex flex-col flex-grow text-center px-2">
                <Link to={`/product/${product.id}`} className="font-serif text-[15px] text-charcoal hover:opacity-70 transition-opacity mb-1.5">
                  {product.name}
                </Link>
                <p className="text-[10px] text-charcoal/50 mb-2 uppercase tracking-widest font-bold">{product.category}</p>
                <span className="font-bold text-[13px] text-charcoal mt-auto">${product.price.toFixed(2)}</span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}
