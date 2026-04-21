import React, { useState, useEffect, useRef } from 'react';
import { MessageCircle, Send, X, Clock, User } from 'lucide-react';

const LiveChatUser = () => {
  const [isOpen, setIsOpen] = useState(false);
  const [session, setSession] = useState(null);
  const [messages, setMessages] = useState([]);
  const [newMessage, setNewMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const messagesEndRef = useRef(null);

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  useEffect(() => {
    if (isOpen) {
      checkExistingSession();
    }
  }, [isOpen]);

  // Simulasi API calls (ganti with actual API calls)
  const checkExistingSession = async () => {
    try {
      // const response = await fetch('/api/chat/check-session');
      // const data = await response.json();
      // if (data.session) {
      //   setSession(data.session);
      //   loadMessages(data.session.id);
      // }
    } catch (error) {
      console.error('Error checking session:', error);
    }
  };

  const startChat = async () => {
    setIsLoading(true);
    try {
      // Simulasi start chat
      const newSession = {
        id: Date.now(),
        status: 'waiting',
        user_id: 1
      };
      setSession(newSession);
      
      // const response = await fetch('/api/chat/start', { method: 'POST' });
      // const data = await response.json();
      // if (data.status === 'success') {
      //   setSession({ id: data.session_id, status: 'waiting' });
      // }
    } catch (error) {
      console.error('Error starting chat:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const sendMessage = async () => {
    if (!newMessage.trim() || !session) return;

    const message = {
      id: Date.now(),
      message: newMessage,
      sender: { name: 'You' },
      created_at: new Date(),
      sender_id: 1
    };

    setMessages(prev => [...prev, message]);
    setNewMessage('');

    try {
      // const response = await fetch(`/api/chat/${session.id}/message`, {
      //   method: 'POST',
      //   headers: { 'Content-Type': 'application/json' },
      //   body: JSON.stringify({ message: newMessage })
      // });
    } catch (error) {
      console.error('Error sending message:', error);
    }
  };

  const endSession = async () => {
    if (!session) return;

    try {
      // const response = await fetch(`/api/chat/${session.id}/end`, { method: 'POST' });
      setSession(null);
      setMessages([]);
    } catch (error) {
      console.error('Error ending session:', error);
    }
  };

  // Simulasi admin menerima chat setelah 3 detik
  useEffect(() => {
    if (session && session.status === 'waiting') {
      const timer = setTimeout(() => {
        setSession(prev => ({ ...prev, status: 'active', admin: { name: 'Admin Support' } }));
        setMessages([{
          id: 1,
          message: 'Halo! Saya adalah admin support. Ada yang bisa saya bantu?',
          sender: { name: 'Admin Support' },
          created_at: new Date(),
          sender_id: 2
        }]);
      }, 3000);
      return () => clearTimeout(timer);
    }
  }, [session]);

  return (
    <>
      {/* Chat Button */}
      <button
        onClick={() => setIsOpen(true)}
        className="fixed bottom-6 right-6 bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition-all duration-300 z-50"
      >
        <MessageCircle size={24} />
      </button>

      {/* Chat Window */}
      {isOpen && (
        <div className="fixed bottom-6 right-6 w-80 h-96 bg-white rounded-lg shadow-xl border border-gray-200 flex flex-col z-50">
          {/* Header */}
          <div className="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
            <div>
              <h3 className="font-semibold">Live Chat</h3>
              {session && (
                <p className="text-sm opacity-90">
                  {session.status === 'waiting' && 'Menunggu admin...'}
                  {session.status === 'active' && `Chat dengan ${session.admin?.name || 'Admin'}`}
                </p>
              )}
            </div>
            <button
              onClick={() => setIsOpen(false)}
              className="text-white hover:text-gray-200"
            >
              <X size={20} />
            </button>
          </div>

          {/* Content */}
          <div className="flex-1 flex flex-col">
            {!session ? (
              /* Start Chat */
              <div className="flex-1 flex flex-col items-center justify-center p-6 text-center">
                <MessageCircle size={48} className="text-blue-600 mb-4" />
                <h4 className="font-semibold mb-2">Mulai Live Chat</h4>
                <p className="text-gray-600 text-sm mb-4">
                  Hubungi admin untuk mendapatkan bantuan langsung
                </p>
                <button
                  onClick={startChat}
                  disabled={isLoading}
                  className="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg disabled:opacity-50"
                >
                  {isLoading ? 'Memulai...' : 'Mulai Chat'}
                </button>
              </div>
            ) : session.status === 'waiting' ? (
              /* Waiting Queue */
              <div className="flex-1 flex flex-col items-center justify-center p-6 text-center">
                <Clock size={48} className="text-orange-500 mb-4 animate-pulse" />
                <h4 className="font-semibold mb-2">Dalam Antrian</h4>
                <p className="text-gray-600 text-sm mb-4">
                  Mohon tunggu, Anda sedang berada dalam antrian. Admin akan segera membantu Anda.
                </p>
                <button
                  onClick={endSession}
                  className="text-red-600 hover:text-red-700 text-sm"
                >
                  Batalkan
                </button>
              </div>
            ) : (
              /* Active Chat */
              <>
                {/* Messages */}
                <div className="flex-1 overflow-y-auto p-4 space-y-3">
                  {messages.map((message) => (
                    <div
                      key={message.id}
                      className={`flex ${message.sender_id === 1 ? 'justify-end' : 'justify-start'}`}
                    >
                      <div className={`max-w-xs px-3 py-2 rounded-lg ${
                        message.sender_id === 1
                          ? 'bg-blue-600 text-white'
                          : 'bg-gray-100 text-gray-800'
                      }`}>
                        <p className="text-sm">{message.message}</p>
                        <p className="text-xs opacity-70 mt-1">
                          {new Date(message.created_at).toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                          })}
                        </p>
                      </div>
                    </div>
                  ))}
                  <div ref={messagesEndRef} />
                </div>

                {/* Message Input */}
                <div className="border-t border-gray-200 p-4">
                  <div className="flex space-x-2">
                    <input
                      type="text"
                      value={newMessage}
                      onChange={(e) => setNewMessage(e.target.value)}
                      onKeyPress={(e) => e.key === 'Enter' && sendMessage()}
                      placeholder="Ketik pesan..."
                      className="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                    <button
                      onClick={sendMessage}
                      disabled={!newMessage.trim()}
                      className="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg disabled:opacity-50"
                    >
                      <Send size={16} />
                    </button>
                  </div>
                  <button
                    onClick={endSession}
                    className="w-full mt-2 text-red-600 hover:text-red-700 text-sm"
                  >
                    Akhiri Sesi Chat
                  </button>
                </div>
              </>
            )}
          </div>
        </div>
      )}
    </>
  );
};

export default LiveChatUser;