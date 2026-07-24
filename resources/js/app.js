//

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import "./echo";
console.log("Echo file loaded");

window.Echo.channel("posts").listen(".post.created", (e) => {
    console.log("New Post Arrived");

    console.log(e.post);

    alert("New post: " + e.post.title);
});

window.Echo.channel("test-channel").listen(".TestEvent", (e) => {
    console.log("WORKING:", e);
    alert(e.message);
});
