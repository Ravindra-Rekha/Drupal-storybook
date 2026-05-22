import template from "./card.twig";
import "./card.css";

export default {
  title: "Components/Card"
};

export const Default = () =>
  template({
    title: "Drupal Storybook Card",
    description: "This is a reusable card component built with Drupal SDC and Storybook.",
    image: "https://via.placeholder.com/320x180",
    url: "#"
  });