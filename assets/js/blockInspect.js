// // Disable right-click
// document.addEventListener('contextmenu', (e) => e.preventDefault());

// function ctrlShiftKey(e, key) {
//   return e.ctrlKey && e.shiftKey && e.key === key;
// }

// document.addEventListener('keydown', (e) => {
//   // Disable F12, Ctrl + Shift + I, Ctrl + Shift + J, Ctrl + Shift + C, Ctrl + U
//   if (
//     e.code === 'F12' || // F12 key
//     ctrlShiftKey(e, 'I') || // Ctrl + Shift + I
//     ctrlShiftKey(e, 'J') || // Ctrl + Shift + J
//     ctrlShiftKey(e, 'C') || // Ctrl + Shift + C
//     (e.ctrlKey && e.key === 'u') // Ctrl + U
//   ) {
//     e.preventDefault();
//     location.reload(); // Reload the page
//   }
// });
