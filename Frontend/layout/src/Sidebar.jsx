// const { useContext, createContext, useState, useEffect } = React;
// const SidebarContext = createContext();

// function Sidebar({ children }) {
//     // Ingat kondisi sidebar antar halaman
//     const [expanded, setExpanded] = useState(() => {
//         try { return localStorage.getItem("sidebar-expanded") !== "false"; }
//         catch { return true; }
//     });

//     // Transisi baru aktif setelah render pertama, jadi tidak ada animasi saat halaman dimuat
//     const [ready, setReady] = useState(false);
//     useEffect(() => {
//         const id = requestAnimationFrame(() => setReady(true));
//         return () => cancelAnimationFrame(id);
//     }, []);

//     const { nama, role } = window.APP_DATA;
//     const tr = ready ? "transition-all duration-300" : "";

//     const toggle = () => {
//         setExpanded((curr) => {
//             try { localStorage.setItem("sidebar-expanded", String(!curr)); } catch {}
//             return !curr;
//         });
//     };

//     return (
//         <aside className="h-screen sticky top-0">
//             <nav className="h-full flex flex-col bg-white border-r shadow-sm">
//                 {/* Header */}
//                 <div className="p-4 pb-2 flex justify-between items-center">
//                     <span
//                         className={`font-bold text-indigo-700 text-lg overflow-hidden whitespace-nowrap ${tr} ${
//                             expanded ? "w-40" : "w-0"
//                         }`}
//                     >
//                         KANTIN DIGITAL
//                     </span>
//                     <button
//                         onClick={toggle}
//                         className="p-1.5 w-8 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-700"
//                     >
//                         {expanded ? "<" : ">"}
//                     </button>
//                 </div>

//                 {/* Menu */}
//                 <SidebarContext.Provider value={{ expanded, tr }}>
//                     <ul className="flex-1 px-3 mt-2">{children}</ul>
//                 </SidebarContext.Provider>

//                 {/* Footer user */}
//                 <div className="border-t py-3">
//                     <div
//                         className={`flex justify-between items-center overflow-hidden ${tr} ${
//                             expanded ? "w-52 ml-3" : "w-0"
//                         }`}
//                     >
//                         <div className="leading-4">
//                             <h4 className="font-semibold text-sm whitespace-nowrap">{nama}</h4>
//                             <span className="text-xs text-gray-600">{role.toUpperCase()}</span>
//                         </div>
//                         <a
//                             href="../Auth/logout.php"
//                             className="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap mr-3"
//                         >
//                             LOG OUT
//                         </a>
//                     </div>
//                 </div>
//             </nav>
//         </aside>
//     );
// }

// function SidebarItem({ text, href, active, alert }) {
//     const { expanded, tr } = useContext(SidebarContext);

//     return (
//         <li>
//             <a
//                 href={href}
//                 className={`
//                     relative flex items-center py-2 px-3 my-1
//                     font-medium rounded-md cursor-pointer
//                     transition-colors group
//                     ${
//                         active
//                             ? "bg-gradient-to-tr from-indigo-200 to-indigo-100 text-indigo-800"
//                             : "hover:bg-indigo-50 text-gray-600"
//                     }
//                 `}
//             >
//                 {/* Saat collapse: tampilkan huruf pertama */}
//                 {!expanded && (
//                     <span className="w-6 text-center font-bold uppercase">
//                         {text.charAt(0)}
//                     </span>
//                 )}

//                 {/* Saat expand: tampilkan teks */}
//                 <span
//                     className={`overflow-hidden whitespace-nowrap ${tr} ${
//                         expanded ? "w-52 ml-1" : "w-0"
//                     }`}
//                 >
//                     {text}
//                 </span>

//                 {/* Titik notifikasi */}
//                 {alert && (
//                     <div
//                         className={`absolute right-2 w-2 h-2 rounded bg-indigo-400 ${
//                             expanded ? "" : "top-2"
//                         }`}
//                     />
//                 )}

//                 {/* Tooltip saat collapse */}
//                 {!expanded && (
//                     <div
//                         className="
//                             absolute left-full rounded-md px-2 py-1 ml-6
//                             bg-indigo-100 text-indigo-800 text-sm
//                             invisible opacity-20 -translate-x-3 transition-all
//                             group-hover:visible group-hover:opacity-100 group-hover:translate-x-0
//                             whitespace-nowrap z-50
//                         "
//                     >
//                         {text}
//                     </div>
//                 )}
//             </a>
//         </li>
//     );
// }

// function App() {
//     const { role, currentPage } = window.APP_DATA;

//     return (
//         <Sidebar>
//             {role === "admin" && (
//                 <>
//                     <SidebarItem text="Dashboard" href="../admin/dashboard.php" active={currentPage === "dashboard.php"} />
//                     <SidebarItem text="Buat Akun" href="../admin/registrasi.php" active={currentPage === "registrasi.php"} />
//                     <SidebarItem text="Semua Transaksi" href="../admin/laporan.php" active={currentPage === "laporan.php"} />
//                 </>
//             )}

//             {role === "penjual" && (
//                 <>
//                     <SidebarItem text="Dashboard" href="../penjual/dashboard.php" active={currentPage === "dashboard.php"} />
//                     <SidebarItem text="Produk Saya" href="../penjual/produk.php" active={currentPage === "produk.php"} />
//                     <SidebarItem text="Kupon Diskon" href="../penjual/kupon.php" active={currentPage === "kupon.php"} />
//                     <SidebarItem text="Pesanan Masuk" href="../penjual/pesanan.php" active={currentPage === "pesanan.php"} alert />
//                     <SidebarItem text="Qris Code" href="../penjual/profil.php" active={currentPage === "profil.php"} />
//                 </>
//             )}

//             {role !== "admin" && role !== "penjual" && (
//                 <>
//                     <SidebarItem text="Belanja Produk" href="../user/katalog.php" active={currentPage === "katalog.php"} />
//                     <SidebarItem text="Riwayat Belanja" href="../user/riwayat.php" active={currentPage === "riwayat.php"} />
//                 </>
//             )}
//         </Sidebar>
//     );
// }

// const root = ReactDOM.createRoot(document.getElementById("sidebar-root"));
// root.render(<App />);