import ColorPicker from "@stimulus-components/color-picker";
import PasswordVisibility from "@stimulus-components/password-visibility";
import ReadMore from "@stimulus-components/read-more";
import { startStimulusApp } from "@symfony/stimulus-bundle";
import Swup from "@symfony/ux-swup";

const app = startStimulusApp();
// Connect Symfony UX Inspector to the Stimulus application in debug mode.
if (app.debug) {
    window.Stimulus = app;
}
// register any custom, 3rd party controllers here
// app.register('some_controller_name', SomeImportedController);
app.register("color-picker", ColorPicker);
app.register("password-visibility", PasswordVisibility);
app.register("read-more", ReadMore);
app.register("swup", Swup);
