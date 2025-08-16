import { useCart } from '@/context/CartContext';
import Modal from 'react-modal';

Modal.setAppElement('#app');

export default function CartModal({ isOpen, onRequestClose }) {
    
    const { cart, updateQuantity, removeFromCart } = useCart();

    // حساب إجمالي عدد المنتجات في السلة
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);

    // حساب إجمالي السعر
    const totalPrice = cart.reduce(
        (total, item) => total + item.price * item.quantity,
        0,
    );

    return (
        <>
            <Modal
                isOpen={isOpen}
                onRequestClose={onRequestClose}
                className="fixed inset-0 flex items-center justify-center"
                overlayClassName="fixed inset-0 bg-black bg-opacity-50"
            >
                <div className="w-100 rounded-lg bg-white p-8 dark:bg-gray-800 dark:text-white">
                    <h2 className="mb-6 mr-10 text-3xl font-bold text-gray-800 dark:text-white">
                        Your Cart
                    </h2>
                    <p className="bg-white text-right dark:bg-gray-800 dark:text-white">
                        Total:
                    </p>
                    <ul>
                        {cart.length > 0 ? (
                            cart.map((item) => (
                                <li
                                    key={item.id}
                                    className="mb-4 flex items-center justify-between"
                                >
                                    <span className="text-gray-700 dark:text-white">
                                        {item.name} x {item.quantity}
                                    </span>
                                    <div className="flex items-center space-x-2">
                                        <button
                                            onClick={() =>
                                                updateQuantity(
                                                    item.id,
                                                    item.quantity - 1,
                                                )
                                            }
                                            className="rounded bg-gray-300 px-2 py-1 dark:bg-blue-600 dark:text-white"
                                        >
                                            -
                                        </button>
                                        <span>{item.quantity}</span>
                                        <button
                                            onClick={() =>
                                                updateQuantity(
                                                    item.id,
                                                    item.quantity + 1,
                                                )
                                            }
                                            className="rounded bg-gray-300 px-2 py-1 dark:bg-green-600"
                                        >
                                            +
                                        </button>
                                        <button
                                            onClick={() =>
                                                removeFromCart(item.id)
                                            }
                                            className="ml-2 text-red-500"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                    <span className="ml-4 text-gray-700 dark:text-white">
                                        $
                                        {(item.price * item.quantity).toFixed(
                                            2,
                                        )}
                                    </span>
                                </li>
                            ))
                        ) : (
                            <p className="text-gray-500">Your cart is empty.</p>
                        )}
                    </ul>
                    <p>Total Items: {totalItems}</p>

                    <p>Total Price: $ {totalPrice}</p>

                    {cart.length > 0 && (
                        <div className="mt-6 text-right">
                            <p className="text-xl font-semibold text-gray-800">
                                ${totalPrice.toFixed(2)}
                            </p>
                        </div>
                    )}

                    <button
                        onClick={() => navigate('/checkout')} // الانتقال إلى صفحة الدفع عند الضغط
                        className="mt-4 w-full rounded-lg bg-blue-600 py-2 font-semibold text-white hover:bg-blue-700"
                    >
                        Buy
                    </button>
                    <button
                        onClick={onRequestClose}
                        className="mt-4 w-full rounded-lg bg-blue-600 py-2 font-semibold text-white hover:bg-blue-700"
                    >
                        Close
                    </button>
                </div>
            </Modal>
        </>
    );
}
