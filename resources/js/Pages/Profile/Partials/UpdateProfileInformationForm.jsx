import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Link, useForm, usePage } from '@inertiajs/react';
import { Transition } from '@headlessui/react';
import React,{ useState } from 'react';
import { ReactPhotoEditor } from 'react-photo-editor';

function UploadImage() {
    const [file, setFile] = useState();
  const [showModal, setShowModal] = useState(false);

  // Show modal if file is selected
  const showModalHandler = () => {
    if (file) {
      setShowModal(true);
    }
  };

  // Hide modal
  const hideModal = () => {
    setShowModal(false);
  };

  // Save edited image
  const handleSaveImage = (editedFile) => {
    setFile(editedFile);
    // Do something with the edited file
    alert('to be implemented');
    hideModal();
  };

  const setFileData = (e) => {
    if (e?.target?.files && e.target.files.length > 0) {
      setFile(e.target.files[0]);
    }
  };

  return (
    <>
      <input type='file' className='dark:border-gray-700 border text-gray-400 mr-2 rounded-lg' onChange={(e) => setFileData(e)} multiple={false} placeholder='No Image selected' />

      <button onClick={showModalHandler} className='px-2 bg-white border-0 rounded-lg h-[1.875rem]inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 false ' >EDIT PHOTO</button>

      <ReactPhotoEditor
        open={showModal}
        onClose={hideModal}
        file={file}
        onSaveImage={handleSaveImage}
        allowColorEditing={false}
        allowFlip={false}
        allowRotate={false}
        allowDrawing={false}
      />
    </>
  );
}

// class UploadImage extends React.Component {
//     constructor(props) {
//     super(props);
//     this.state = {
//     image: "",
//     allowZoomOut: false,
//     position: { x: 0.5, y: 0.5 },
//     scale: 1,
//     rotate: 0,
//     borderRadius: 50,
//     preview: null,
//     width: 330,
//     height: 330,
//     };
//     this.handleSubmit = this.handleSubmit.bind(this);
//     }
//     handleNewImage = (e) => {
//     this.setState({ image: e.target.files[0] });
//     };
//     handleScale = (e) => {
//     const scale = parseFloat(e.target.value);
//     this.setState({ scale });
//     };
//     handlePositionChange = (position) => {
//     this.setState({ position });
//     };
//     setEditorRef = (editor) => (this.editor = editor);

//     async handleSubmit(e) {
//     if (this.editor) {
//     // This returns a HTMLCanvasElement, it can be made into a data URL or a blob,
//     // drawn on another canvas, or added to the DOM.
//     const img = this.editor.getImageScaledToCanvas().toDataURL();
//     }
//     }
//     render() {
//     return (
//     <div>
//     <div>
//     <ReactAvatarEditor
//     ref={this.setEditorRef}
//     scale={parseFloat(this.state.scale)}
//     width={this.state.width}
//     height={this.state.height}
//     position={this.state.position}
//     onPositionChange={this.handlePositionChange}
//     rotate={parseFloat(this.state.rotate)}
//     borderRadius={this.state.width / (100 / this.state.borderRadius)}
//     image={this.state.image}
//     color={[255, 255, 255, 0.6]}
//     className="editor-canvas"
//     />
//     </div>
//     <br />
//     <label>
//     <input
//     name="upload-img-input"
//     type="file"
//     onChange={this.handleNewImage}
//     />
//     <h3>Upload Photo</h3>
//     </label>
//     <br />
//     <h3>Zoom</h3>
//     <input
//     name="scale"
//     type="range"
//     onChange={this.handleScale}
//     min={this.state.allowZoomOut ? "0.1" : "1"}
//     max="2"
//     step="0.01"
//     defaultValue="1"
//     />
//     <div>
//     <button onClick={this.handleSubmit}>
//     SUBMIT
//     </button>
//     </div>
//     </div>
//     )}}
export default function UpdateProfileInformation({ mustVerifyEmail, status, className }) {
    const user = usePage().props.auth.user;

    const { data, setData, patch, errors, processing, recentlySuccessful } = useForm({
        name: user.name,
        email: user.email,
    });

    const submit = (e) => {
        e.preventDefault();

        patch(route('profile.update'));
    };

    return (
        <section className={className}>
            <header>
                <UploadImage />
                <h2 className="text-lg font-medium text-gray-900 dark:text-gray-100">Profile Information</h2>

                <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Update your account's profile information and email address.
                </p>
            </header>

            export default UploadImage;
            <form onSubmit={submit} className="mt-6 space-y-6">
                <div>
                    <InputLabel htmlFor="name" value="Name" />

                    <TextInput
                        id="name"
                        className="mt-1 block w-full"
                        value={data.name}
                        onChange={(e) => setData('name', e.target.value)}
                        required
                        isFocused
                        autoComplete="name"
                    />

                    <InputError className="mt-2" message={errors.name} />
                </div>

                <div>
                    <InputLabel htmlFor="email" value="Email" />

                    <TextInput
                        id="email"
                        type="email"
                        className="mt-1 block w-full"
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        required
                        autoComplete="username"
                    />

                    <InputError className="mt-2" message={errors.email} />
                </div>

                {mustVerifyEmail && user.email_verified_at === null && (
                    <div>
                        <p className="text-sm mt-2 text-gray-800 dark:text-gray-200">
                            Your email address is unverified.
                            <Link
                                href={route('verification.send')}
                                method="post"
                                as="button"
                                className="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                            >
                                Click here to re-send the verification email.
                            </Link>
                        </p>

                        {status === 'verification-link-sent' && (
                            <div className="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
                                A new verification link has been sent to your email address.
                            </div>
                        )}
                    </div>
                )}

                <div className="flex items-center gap-4">
                    <PrimaryButton disabled={processing}>Save</PrimaryButton>

                    <Transition
                        show={recentlySuccessful}
                        enterFrom="opacity-0"
                        leaveTo="opacity-0"
                        className="transition ease-in-out"
                    >
                        <p className="text-sm text-gray-600 dark:text-gray-400">Saved.</p>
                    </Transition>
                </div>
            </form>
        </section>
    );
}
