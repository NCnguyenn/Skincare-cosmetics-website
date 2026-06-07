import { useState } from 'react';
import { Link } from 'react-router-dom';
import { mockProducts } from '../data/mock';

export default function Checkout() {
  const [shippingMethod, setShippingMethod] = useState('standard');
  const [paymentMethod, setPaymentMethod] = useState('cod');

  const cartItems = [
    { ...mockProducts[0], quantity: 1 },
    { ...mockProducts[1], quantity: 2 }
  ];

  const subtotal = cartItems.reduce((acc, item) => acc + (item.price * item.quantity), 0);
  const shipping = shippingMethod === 'standard' ? 5.99 : 14.99;
  const tax = subtotal * 0.08;
  const total = subtotal + shipping + tax;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    alert('Order Placed Successfully! Your Order ID is #GLW-893248');
    window.location.href = '/profile';
  };

  return (
    <div className="bg-background min-h-screen">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 lg:pt-16">
        <h1 className="font-serif text-4xl text-charcoal mb-10 text-center leading-tight">Checkout</h1>
        
        <form onSubmit={handleSubmit} className="flex flex-col lg:flex-row gap-12 max-w-5xl mx-auto">
          
          {/* Left Column */}
          <div className="lg:w-2/3 space-y-10">
            
            {/* 1. Shipping Address */}
            <section className="bg-transparent border border-charcoal/10 p-6 md:p-8">
              <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-6 border-b border-charcoal/10 pb-4">1. Shipping Address</h2>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                <div className="col-span-1 md:col-span-2">
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Full Name</label>
                  <input type="text" required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal placeholder-charcoal/30" placeholder="e.g. Jane Doe" />
                </div>
                <div>
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Email Address</label>
                  <input type="email" required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal placeholder-charcoal/30" placeholder="jane@example.com" />
                </div>
                <div>
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Phone Number</label>
                  <input type="tel" required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal placeholder-charcoal/30" placeholder="+1 (555) 000-0000" />
                </div>
                <div className="col-span-1 md:col-span-2">
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Street Address</label>
                  <input type="text" required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal placeholder-charcoal/30" placeholder="123 Luxury Lane, Apt 4B" />
                </div>
                <div>
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">City</label>
                  <select required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal">
                    <option value="">Select City</option>
                    <option value="ny">New York</option>
                    <option value="la">Los Angeles</option>
                    <option value="ldn">London</option>
                  </select>
                </div>
                <div>
                  <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Postal Code</label>
                  <input type="text" required className="w-full border-b border-charcoal/20 py-2 outline-none focus:border-charcoal text-[13px] bg-transparent text-charcoal placeholder-charcoal/30" placeholder="10001" />
                </div>
              </div>
            </section>

            {/* 2. Shipping Method */}
            <section className="bg-transparent border border-charcoal/10 p-6 md:p-8">
              <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-6 border-b border-charcoal/10 pb-4">2. Shipping Method</h2>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label className={`border p-4 cursor-pointer transition-colors ${shippingMethod === 'standard' ? 'border-charcoal bg-charcoal/5' : 'border-charcoal/10 hover:border-charcoal/30'}`}>
                  <div className="flex justify-between items-center mb-1">
                    <div className="flex items-center">
                      <input type="radio" name="shipping" checked={shippingMethod === 'standard'} onChange={() => setShippingMethod('standard')} className="mr-3 accent-charcoal" />
                      <span className="font-serif text-charcoal">Standard Delivery</span>
                    </div>
                    <span className="font-bold text-sm text-charcoal">$5.99</span>
                  </div>
                  <p className="text-[10px] uppercase font-bold tracking-widest text-charcoal/50 ml-7">3-5 Business Days</p>
                </label>
                <label className={`border p-4 cursor-pointer transition-colors ${shippingMethod === 'express' ? 'border-charcoal bg-charcoal/5' : 'border-charcoal/10 hover:border-charcoal/30'}`}>
                  <div className="flex justify-between items-center mb-1">
                    <div className="flex items-center">
                      <input type="radio" name="shipping" checked={shippingMethod === 'express'} onChange={() => setShippingMethod('express')} className="mr-3 accent-charcoal" />
                      <span className="font-serif text-charcoal">Express Delivery</span>
                    </div>
                    <span className="font-bold text-sm text-charcoal">$14.99</span>
                  </div>
                  <p className="text-[10px] uppercase font-bold tracking-widest text-charcoal/50 ml-7">1-2 Business Days</p>
                </label>
              </div>
            </section>

            {/* 3. Payment Method */}
            <section className="bg-transparent border border-charcoal/10 p-6 md:p-8">
              <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-6 border-b border-charcoal/10 pb-4">3. Payment Method</h2>
              <div className="space-y-4">
                <label className={`border p-4 cursor-pointer transition-colors flex items-center ${paymentMethod === 'cod' ? 'border-charcoal bg-charcoal/5' : 'border-charcoal/10 hover:border-charcoal/30'}`}>
                  <input type="radio" name="payment" checked={paymentMethod === 'cod'} onChange={() => setPaymentMethod('cod')} className="mr-3 accent-charcoal" />
                  <div>
                    <div className="font-serif text-charcoal text-[15px]">Cash on Delivery (COD)</div>
                    <div className="text-[11px] text-charcoal/60 mt-0.5">Pay when you receive your order.</div>
                  </div>
                </label>
                <label className={`border p-4 cursor-pointer transition-colors flex items-center ${paymentMethod === 'bank' ? 'border-charcoal bg-charcoal/5' : 'border-charcoal/10 hover:border-charcoal/30'}`}>
                  <input type="radio" name="payment" checked={paymentMethod === 'bank'} onChange={() => setPaymentMethod('bank')} className="mr-3 accent-charcoal" />
                  <div>
                    <div className="font-serif text-charcoal text-[15px]">Bank Transfer</div>
                    <div className="text-[11px] text-charcoal/60 mt-0.5">Transfer directly to our account. Details provided next.</div>
                  </div>
                </label>
              </div>
            </section>

          </div>

          {/* Right Column: Order Summary Sticky block */}
          <div className="lg:w-1/3">
            <div className="bg-charcoal text-white p-6 md:p-8 sticky top-28 shadow-xl">
               <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-white/70 mb-6 border-b border-white/10 pb-4">Your Order</h2>
              
              <div className="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                {cartItems.map(item => (
                  <div key={item.id} className="flex gap-4">
                    <img src={item.image} alt={item.name} className="w-16 h-20 object-cover bg-white" />
                    <div className="flex-1 flex flex-col justify-center">
                      <div className="text-sm font-serif leading-tight mb-1 text-white">{item.name}</div>
                      <div className="text-[11px] text-white/50 tracking-wide uppercase font-bold">Qty: {item.quantity} × ${item.price.toFixed(2)}</div>
                    </div>
                  </div>
                ))}
              </div>

              <div className="space-y-3 pt-6 border-t border-white/10 text-[13px] text-white/70">
                <div className="flex justify-between">
                  <span>Subtotal</span>
                  <span className="font-bold text-white">${subtotal.toFixed(2)}</span>
                </div>
                <div className="flex justify-between">
                  <span>Shipping</span>
                  <span className="font-bold text-white">${shipping.toFixed(2)}</span>
                </div>
                <div className="flex justify-between">
                  <span>Estimated Tax</span>
                  <span className="font-bold text-white">${tax.toFixed(2)}</span>
                </div>
              </div>

              <div className="pt-6 border-t border-white/10 mt-6 mb-8 flex justify-between items-end">
                <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-white/70">Total</span>
                <span className="font-serif text-4xl text-white">${total.toFixed(2)}</span>
              </div>

              <button type="submit" className="w-full bg-primary text-charcoal font-bold py-4 text-[10px] uppercase tracking-widest hover:bg-primary-hover transition-colors">
                Place Order
              </button>
              
              <p className="mt-4 text-center text-[10px] text-white/40 leading-relaxed uppercase tracking-widest font-bold">By placing your order, you agree to our <br/>Terms of Service & Privacy Policy.</p>
            </div>
          </div>

        </form>
      </div>
    </div>
  );
}
