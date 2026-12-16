# Matomo AcquisitionEvolutionWidget Plugin

## Description

Adds the **Acquisition > Overview > "Evolution over the period"** graph to the list of dashboard widgets.

Matomo already renders this graph as a widget, but the Referrers plugin marks it as "not widgetizable",
so it can't be added to a dashboard. This plugin listens to the `Widget.filterWidgets` event and adds a
dashboard copy of that widget, titled **Channel types over time**. It is rendered by the same Matomo
code as the graph on Acquisition > Overview: same graph, same metric picker (visits, unique visitors,
users, actions) and same channel-type picker. The Acquisition > Overview page itself is unchanged.

The widget can also be embedded through Widgetize (Platform > Widgets).

Requires Matomo 6.

## Installation

1. Put the plugin in your Matomo `plugins/` directory, in a folder named exactly `AcquisitionEvolutionWidget`
   (Matomo requires the folder name to match the plugin name), for example:
   `git clone https://github.com/bmarotta/matomo-plugin-acquisition-evolution-widget.git plugins/AcquisitionEvolutionWidget`
2. Activate it under Administration > System > Plugins, or run:
   `./console plugin:activate AcquisitionEvolutionWidget`

## Usage

Open Dashboard > Dashboard > Widgets > Acquisition and pick **Channel types over time**.

## Screenshots

![Widget on the dashboard](screenshots/Widget_on_the_dashboard.png)
