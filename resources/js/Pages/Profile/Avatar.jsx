import React, { useState, useEffect } from 'react';
import { Head, router } from '@inertiajs/react';
import Navbar from '@/Components/Navbar';

export default function Avatar({ avatars = [], selected = null }) {
  const validAvatars = Array.isArray(avatars)
    ? avatars.filter((a) => a && a.id && a.src)
    : [];

  const initialIndex = selected
    ? Math.max(
        0,
        validAvatars.findIndex((a) => a.id === selected)
      )
    : 0;

  const [index, setIndex] = useState(initialIndex);
  const [touchStartX, setTouchStartX] = useState(null);
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    setIndex(initialIndex);
  }, [initialIndex]);

  const value = validAvatars[index]?.id ?? null;

  const prev = () => {
    if (!validAvatars.length) return;
    setIndex((i) => (i > 0 ? i - 1 : validAvatars.length - 1));
  };

  const next = () => {
    if (!validAvatars.length) return;
    setIndex((i) => (i < validAvatars.length - 1 ? i + 1 : 0));
  };

  const onTouchStart = (e) => setTouchStartX(e.touches?.[0]?.clientX ?? null);

  const onTouchEnd = (e) => {
    if (touchStartX == null) return;
    const dx = (e.changedTouches?.[0]?.clientX ?? 0) - touchStartX;
    if (Math.abs(dx) > 40) {
      if (dx > 0) prev();
      else next();
    }
    setTouchStartX(null);
  };

  const onKeyDown = (e) => {
    if (e.key === 'ArrowLeft') prev();
    if (e.key === 'ArrowRight') next();
    if (e.key === 'Enter') submit();
  };

  const submit = () => {
    if (!value || submitting) return;
    setSubmitting(true);

    const hasRoute = typeof route === 'function';
    const chooseUrl = hasRoute
      ? route('profile.avatar.choose', {}, false)
      : '/profile/avatar/choose';
    const welcomeUrl = hasRoute ? route('welcome', {}, false) : '/welcome';
    const csrf = document
      .querySelector('meta[name="csrf-token]')
      ?.getAttribute('content');

    router.post(
      chooseUrl,
      { avatar_id: value },
      {
        headers: {
          'X-CSRF-TOKEN': csrf ?? '',
          'X-Requested-With': 'XMLHttpRequest',
        },
        onSuccess: () => router.visit(welcomeUrl),
        onFinish: () => setSubmitting(false),
      }
    );
  };

  if (!validAvatars.length) {
    return (
      <>
        <Head title="Avatar" />
        <div className="grid min-h-screen text-white/80 place-items-center">
          Keine Avatare gefunden.
        </div>
      </>
    );
  }

  const prevIndex = (index - 1 + validAvatars.length) % validAvatars.length;
  const nextIndex = (index + 1) % validAvatars.length;

  return (
    <>
      <Head title="Avatar" />
      <div
        className="relative flex flex-col w-full min-h-screen"
        style={{
          backgroundImage: 'url(/images/BG_dark.png)',
          backgroundSize: 'cover',
          backgroundPosition: 'center',
        }}
      >
        <Navbar
          title="Avatar"
          showBack={true}
          variant="minimal"
          hideIcons={true}
        />
        <div
          className="z-10 flex flex-col items-center justify-center flex-1 mb-[-13rem] outline-none"
          tabIndex={0}
          onKeyDown={onKeyDown}
        >
          {/* Avatar Slider */}
          <div
            className="flex items-center justify-center w-full gap-0 px-8 mb-16"
            onTouchStart={onTouchStart}
            onTouchEnd={onTouchEnd}
          >
            {/* Left Arrow */}
            <button type="button" onClick={prev} className="focus:outline-none">
              <img
                src="/images/left_arrow.png"
                alt="Zurück"
                className="w-20 h-[80px]"
              />
            </button>
            {/* Avatar Display */}
            <div className="flex items-center justify-center w-full gap-[8rem]">
              {/* Prev Avatar */}
              <button
                type="button"
                onClick={prev}
                className="flex items-center justify-center w-[15%] overflow-hidden h-[15%] rounded-3xl bg-neutral-900 opacity-80"
              >
                <img
                  src={validAvatars[prevIndex]?.src}
                  alt={validAvatars[prevIndex]?.label}
                  className="object-cover w-full h-full filter brightness-50"
                />
              </button>

              {/* Current Avatar */}
              <div className="flex items-center justify-center w-[20%] h-[35%] overflow-hidden rounded-3xl bg-neutral-800">
                <img
                  src={validAvatars[index]?.src}
                  alt={validAvatars[index]?.label}
                  className="object-cover w-full h-full"
                />
              </div>

              {/* Next Avatar */}
              <button
                type="button"
                onClick={next}
                className="flex items-center justify-center w-[15%] overflow-hidden h-[15%] rounded-3xl bg-neutral-800 opacity-80"
              >
                <img
                  src={validAvatars[nextIndex]?.src}
                  alt={validAvatars[nextIndex]?.label}
                  className="object-cover w-full h-full filter brightness-50"
                />
              </button>
            </div>

            {/* Right Arrow */}
            <button type="button" onClick={next} className="focus:outline-none">
              <img
                src="/images/right_arrow.png"
                alt="Weiter"
                className="w-20 h-25"
              />
            </button>
          </div>

          {/* Select Button */}
          <div className="flex justify-center mt-[5rem] w-full">
            <button
              onClick={submit}
              disabled={!value || submitting}
              className="p-0 bg-transparent border-none focus:outline-none"
              style={{
                opacity: !value || submitting ? 0.5 : 1,
                cursor: !value || submitting ? 'not-allowed' : 'pointer',
                height: '100px',
                width: '800px',
                alignItems: 'center',
                justifyContent: 'center',
              }}
            >
              <img
                src="/images/avatar_button.png"
                alt="Auswählen und weiter"
                style={{
                  width: '800px',
                  height: '100px',
                  objectFit: 'contain',
                  display: 'block',
                }}
              />
            </button>
          </div>
        </div>
      </div>
    </>
  );
}
