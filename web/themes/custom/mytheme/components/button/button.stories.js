import template from "./button.twig";

export default {
  title: "Components/Button"
};

export const Primary = () =>
  template({
    text: "Read More",
    url: "#"
  });