import { useState } from 'react';
import { User, Heart, Settings, LogOut, Package, MapPin } from 'lucide-react';
import { Link } from 'react-router-dom';

export default function Profile() {
  const [activeTab, setActiveTab] = useState('profile');

  const orders = [
    { id: '#GLW-893248', date: 'Oct 24, 2023', total: 114.98, status: 'Processing' },
    { id: '#GLW-762391', date: 'Sep 12, 2023', total: 64.00, status: 'Delivered' },
    { id: '#GLW-239120', date: 'Jul 04, 2023', total: 210.50, status: 'Delivered' }
  ];

  const handleLogout = () => {
    alert("Logged out successfully");
    window.location.href = '/login';
  };

  return (
    <div className="bg-background min-h-screen py-12 md:py-20">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 className="font-serif text-4xl text-charcoal mb-10 leading-tight">My Account</h1>
        
        <div className="flex flex-col lg:flex-row gap-8">
          
          {/* Sidebar */}
          <aside className="lg:w-64 flex-shrink-0">
            <div className="bg-transparent border border-charcoal/10 p-6 md:p-8 flex flex-col h-full">
              <div className="flex items-center space-x-4 mb-8">
                <div className="w-12 h-12 border border-charcoal/30 flex items-center justify-center text-charcoal font-serif text-xl bg-charcoal/5">
                  JD
                </div>
                <div>
                  <h3 className="font-serif text-charcoal text-[15px]">Jane Doe</h3>
                  <p className="text-[9px] uppercase tracking-widest text-charcoal/50 mt-1">Member since 2023</p>
                </div>
              </div>

              <div className="space-y-1 flex-grow">
                <button onClick={() => setActiveTab('profile')} className={`w-full flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold px-4 py-3 transition-colors ${activeTab === 'profile' ? 'bg-charcoal/5 text-charcoal border-l border-charcoal' : 'text-charcoal/50 hover:text-charcoal hover:bg-charcoal/5 focus:outline-none'}`}>
                  <User className="w-3.5 h-3.5" /> <span>Profile Info</span>
                </button>
                <button onClick={() => setActiveTab('orders')} className={`w-full flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold px-4 py-3 transition-colors ${activeTab === 'orders' ? 'bg-charcoal/5 text-charcoal border-l border-charcoal' : 'text-charcoal/50 hover:text-charcoal hover:bg-charcoal/5 focus:outline-none'}`}>
                  <Package className="w-3.5 h-3.5" /> <span>Order History</span>
                </button>
                <Link to="/wishlist" className="w-full flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold px-4 py-3 text-charcoal/50 hover:text-charcoal hover:bg-charcoal/5 transition-colors focus:outline-none">
                  <Heart className="w-3.5 h-3.5" /> <span>Wishlist</span>
                </Link>
                <button onClick={() => setActiveTab('addresses')} className={`w-full flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold px-4 py-3 transition-colors ${activeTab === 'addresses' ? 'bg-charcoal/5 text-charcoal border-l border-charcoal' : 'text-charcoal/50 hover:text-charcoal hover:bg-charcoal/5 focus:outline-none'}`}>
                  <MapPin className="w-3.5 h-3.5" /> <span>Addresses</span>
                </button>
                <button onClick={() => setActiveTab('settings')} className={`w-full flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold px-4 py-3 transition-colors ${activeTab === 'settings' ? 'bg-charcoal/5 text-charcoal border-l border-charcoal' : 'text-charcoal/50 hover:text-charcoal hover:bg-charcoal/5 focus:outline-none'}`}>
                  <Settings className="w-3.5 h-3.5" /> <span>Settings</span>
                </button>
              </div>

              <div className="pt-8 mt-8 border-t border-charcoal/10">
                 <button onClick={handleLogout} className="flex items-center space-x-3 text-[11px] uppercase tracking-widest font-bold text-charcoal/50 hover:text-red-800 transition-colors w-full px-4 focus:outline-none">
                   <LogOut className="w-3.5 h-3.5" /> <span>Logout</span>
                 </button>
              </div>
            </div>
          </aside>

          {/* Main Content Area */}
          <div className="flex-1 bg-transparent border border-charcoal/10 p-6 md:p-10">
            
            {activeTab === 'profile' && (
              <div className="animate-in fade-in duration-300">
                <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-8 border-b border-charcoal/10 pb-4">Personal Information</h2>
                <form className="max-w-xl space-y-6">
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                      <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">First Name</label>
                      <input type="text" defaultValue="Jane" className="w-full py-2 border-b border-charcoal/20 outline-none text-[13px] text-charcoal bg-transparent focus:border-charcoal" />
                    </div>
                    <div>
                      <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Last Name</label>
                      <input type="text" defaultValue="Doe" className="w-full py-2 border-b border-charcoal/20 outline-none text-[13px] text-charcoal bg-transparent focus:border-charcoal" />
                    </div>
                  </div>
                  <div>
                    <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Email Address</label>
                    <input type="email" defaultValue="jane@example.com" className="w-full py-2 border-b border-charcoal/20 outline-none text-[13px] text-charcoal bg-transparent focus:border-charcoal" />
                  </div>
                  <div>
                    <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Phone Number</label>
                    <input type="tel" defaultValue="+1 555-0192" className="w-full py-2 border-b border-charcoal/20 outline-none text-[13px] text-charcoal bg-transparent focus:border-charcoal" />
                  </div>
                  
                  <div className="pt-6">
                    <button type="submit" onClick={(e) => { e.preventDefault(); alert("Profile updated"); }} className="bg-charcoal text-white font-bold py-4 px-8 text-[10px] uppercase tracking-widest shadow-md hover:bg-black transition-colors">
                      Save Changes
                    </button>
                  </div>
                </form>
              </div>
            )}

            {activeTab === 'orders' && (
              <div className="animate-in fade-in duration-300">
                <h2 className="text-[11px] font-bold uppercase tracking-[0.2em] text-charcoal mb-8 border-b border-charcoal/10 pb-4">Order History</h2>
                <div className="overflow-x-auto">
                  <table className="w-full text-left">
                    <thead>
                      <tr className="border-b border-charcoal/10 text-[9px] text-charcoal/50 uppercase tracking-widest font-bold">
                        <th className="p-4 pl-0">Order ID</th>
                        <th className="p-4">Date</th>
                        <th className="p-4 text-center">Total</th>
                        <th className="p-4 text-center">Status</th>
                        <th className="p-4 pr-0 text-right">Action</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-charcoal/10 text-[13px]">
                      {orders.map(order => (
                        <tr key={order.id} className="hover:bg-charcoal/5 transition-colors">
                          <td className="p-4 pl-0 font-bold text-charcoal">{order.id}</td>
                          <td className="p-4 text-charcoal/70">{order.date}</td>
                          <td className="p-4 text-center text-charcoal font-medium">${order.total.toFixed(2)}</td>
                          <td className="p-4 text-center">
                            <span className={`inline-block px-2 text-[10px] uppercase tracking-widest font-bold border ${order.status === 'Delivered' ? 'border-primary/50 text-charcoal/70 bg-primary/10' : 'border-[#E8B4B8]/50 text-[#E8B4B8] bg-[#E8B4B8]/10'}`}>
                              {order.status}
                            </span>
                          </td>
                          <td className="p-4 pr-0 text-right">
                            <button className="text-[10px] uppercase tracking-widest font-bold text-charcoal hover:text-secondary hover:border-secondary border-b border-charcoal/30 flex items-center ml-auto pb-0.5">View</button>
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            )}

            {/* Simple fallbacks for other tabs */}
            {(activeTab === 'addresses' || activeTab === 'settings') && (
              <div className="animate-in fade-in duration-300 flex items-center justify-center h-64 text-gray-400">
                <p>This section is currently under development.</p>
              </div>
            )}
            
          </div>
        </div>
      </div>
    </div>
  );
}
