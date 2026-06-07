import { useState } from 'react';
import { Link } from 'react-router-dom';
import { mockProducts } from '../data/mock';
import { Trash2, Minus, Plus, ArrowLeft } from 'lucide-react';

export default function Cart() {
  const [cartItems, setCartItems] = useState([
    { ...mockProducts[0], quantity: 1 },
    { ...mockProducts[1], quantity: 2 }
  ]);

  const remove = (id: string) => setCartItems(cartItems.filter(i => i.id !== id));
  
  const updateQuantity = (id: string, delta: number) => {
    setCartItems(cartItems.map(item => {
      if (item.id === id) return { ...item, quantity: Math.max(1, item.quantity + delta) };
      return item;
    }));
  };

  const subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.quantity), 0);
  const shipping = subtotal > 50 ? 0 : 5.99;
  const tax = subtotal * 0.08;
  const total = subtotal + shipping + tax;

  if (cartItems.length === 0) {
    return (
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center min-h-[60vh] flex flex-col items-center justify-center">
        <div className="w-24 h-24 mb-6 rounded-full bg-gray-100 flex items-center justify-center mx-auto text-gray-400">
          <Trash2 className="w-10 h-10" />
        </div>
        <h1 className="font-serif text-3xl text-charcoal mb-4">Your cart is currently empty</h1>
        <p className="text-gray-500 mb-8 max-w-md mx-auto">Looks like you haven't added any luxury treats to your cart yet.</p>
        <Link to="/shop" className="bg-charcoal text-white px-8 py-3 font-medium hover:bg-black transition-colors inline-block">
          Return to Shop
        </Link>
      </div>
    );
  }

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
      <h1 className="font-serif text-4xl text-charcoal mb-10 leading-tight border-b border-charcoal/10 pb-6">Shopping Cart <span className="text-charcoal/40 text-2xl relative -top-1">({cartItems.length})</span></h1>

      <div className="flex flex-col lg:flex-row gap-12">
        {/* Cart Table Area */}
        <div className="lg:w-2/3">
          <div className="border border-charcoal/10 bg-transparent">
            <div className="hidden md:grid grid-cols-12 gap-4 border-b border-charcoal/10 p-4 text-[10px] uppercase font-bold tracking-[0.2em] text-charcoal/50 bg-charcoal/5">
              <div className="col-span-6">Product</div>
              <div className="col-span-2 text-center">Price</div>
              <div className="col-span-2 text-center">Qty</div>
              <div className="col-span-2 text-right">Total</div>
            </div>

            <div className="divide-y divide-charcoal/10">
              {cartItems.map((item) => (
                <div key={item.id} className="grid grid-cols-1 md:grid-cols-12 gap-4 p-4 md:p-6 items-center">
                  
                  {/* Left: Image & Name */}
                  <div className="col-span-6 flex items-center gap-4">
                    <img src={item.image} alt={item.name} className="w-20 h-24 md:w-24 md:h-28 object-cover border border-charcoal/5" />
                    <div className="flex flex-col">
                      <div className="text-[9px] text-charcoal/50 font-bold tracking-[0.2em] uppercase mb-1">{item.brand}</div>
                      <Link to={`/product/${item.id}`} className="font-serif text-charcoal text-lg mb-1 leading-snug">
                        {item.name}
                      </Link>
                      <button onClick={() => remove(item.id)} className="text-[10px] uppercase tracking-widest text-charcoal/40 hover:text-charcoal mt-2 flex items-center transition-colors w-fit font-bold">
                        <Trash2 className="w-3 h-3 mr-1" /> Remove
                      </button>
                    </div>
                  </div>

                  {/* Price (Hidden on mobile, total shows instead) */}
                  <div className="hidden md:block col-span-2 text-center text-[13px] text-charcoal/70">
                    ${item.price.toFixed(2)}
                  </div>

                  {/* Quantity */}
                  <div className="col-span-4 md:col-span-2 flex items-center justify-between md:justify-center mt-4 md:mt-0">
                    <span className="md:hidden text-[10px] uppercase tracking-widest text-charcoal/50 font-bold">Quantity:</span>
                    <div className="flex items-center border border-charcoal/20 w-24">
                      <button onClick={() => updateQuantity(item.id, -1)} className="px-2 py-2 text-charcoal/40 hover:text-charcoal transition-colors">
                        <Minus className="w-3.5 h-3.5" />
                      </button>
                      <div className="flex-1 text-center text-xs font-bold">{item.quantity}</div>
                      <button onClick={() => updateQuantity(item.id, 1)} className="px-2 py-2 text-charcoal/40 hover:text-charcoal transition-colors">
                        <Plus className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  </div>

                  {/* Item Total */}
                  <div className="col-span-2 md:col-span-2 text-right text-charcoal flex justify-between md:block mt-2 md:mt-0 text-[13px]">
                    <span className="md:hidden text-[10px] uppercase tracking-widest text-charcoal/50 font-bold">Subtotal:</span>
                    <span className="font-bold">${(item.price * item.quantity).toFixed(2)}</span>
                  </div>
                </div>
              ))}
            </div>
          </div>
          
          <div className="mt-8">
            <Link to="/shop" className="text-[10px] uppercase font-bold tracking-widest text-charcoal border-b border-charcoal/30 pb-1 hover:text-secondary hover:border-secondary transition-all inline-flex items-center">
              <ArrowLeft className="w-3.5 h-3.5 mr-2" /> Continue Shopping
            </Link>
          </div>
        </div>

        {/* Summary Sidebar */}
        <div className="lg:w-1/3">
          <div className="bg-charcoal/5 border border-charcoal/10 p-6 md:p-8">
            <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-6 border-b border-charcoal/10 pb-4">Order Summary</h2>
            
            <div className="space-y-4 mb-6 text-[13px]">
              <div className="flex justify-between">
                <span className="text-charcoal/70">Subtotal</span>
                <span className="font-bold text-charcoal">${subtotal.toFixed(2)}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-charcoal/70">Shipping (Standard)</span>
                <span className="font-bold text-charcoal">{shipping === 0 ? 'Free' : `$${shipping.toFixed(2)}`}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-charcoal/70">Estimated Tax</span>
                <span className="font-bold text-charcoal">${tax.toFixed(2)}</span>
              </div>
            </div>

            <div className="mb-6 pt-6 border-t border-charcoal/10">
              <p className="text-[10px] text-charcoal/50 font-bold uppercase tracking-widest mb-3">Discount Code</p>
              <div className="flex gap-2">
                <input type="text" placeholder="Promo code" className="flex-1 border-b border-charcoal/20 bg-transparent text-[13px] px-2 py-1 outline-none focus:border-charcoal text-charcoal placeholder-charcoal/40" />
                <button className="border-b border-charcoal/40 text-charcoal text-[10px] uppercase font-bold tracking-widest px-2 hover:border-charcoal hover:text-secondary transition-colors">Apply</button>
              </div>
            </div>

            <div className="pt-6 border-t border-charcoal/10 mb-8">
              <div className="flex justify-between items-end">
                <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal">Final Total</span>
                <span className="font-serif text-3xl font-medium text-charcoal">${total.toFixed(2)}</span>
              </div>
            </div>

            <Link to="/checkout" className="block w-full text-center bg-charcoal text-white font-bold py-4 text-[10px] uppercase tracking-widest hover:bg-black transition-colors shadow-md">
              Proceed to Checkout
            </Link>
          </div>
        </div>

      </div>
    </div>
  );
}
