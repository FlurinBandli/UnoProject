import { useState } from 'react';

export default function Navbar() {
  const [isOpen, setIsOpen] = useState(false);

  function toggleMenu() {
    setIsOpen(!isOpen);
  }
  return (
    <div className="absolute top-0 left-0 z-1">
      {!isOpen && (
        <img
          src="/images/icons/menu.svg"
          alt="Menu"
          className="w-[60px] h-[60px] object-cover cursor-pointer"
          onClick={toggleMenu}
        />
      )}
      {isOpen && (
        <>
          <img
            src="/images/icons/menu_popup.svg"
            alt="Close"
            className="w-[300px] h-auto object-cover cursor-pointer"
            onClick={toggleMenu}
          />
        </>
      )}
    </div>
  );
}
